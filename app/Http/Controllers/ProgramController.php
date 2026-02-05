<?php

namespace App\Http\Controllers;

use App\Models\KategoriProgram;
use App\Models\Log;
use App\Models\Program;
use App\Models\User;
use App\Models\Video;
use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = Program::with('kategori', 'produser');

        // Filter pencarian
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->byKategori($request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter tanggal
        if ($request->filled('tgl_dari') && $request->filled('tgl_sampai')) {
            $query->dateRange($request->tgl_dari, $request->tgl_sampai);
        }

        $programs = $query->latest()->paginate(20)->withQueryString();
        $kategoris = KategoriProgram::active()->ordered()->get();

        return view('programs.index', compact('programs', 'kategoris'));
    }

    public function create()
    {
        $kategoris = KategoriProgram::active()->ordered()->get();
        $produsers = User::role('Produser')->active()->get();
        
        return view('programs.create', compact('kategoris', 'produsers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_program,id',
            'jenis' => 'required|in:Live,Rekaman',
            'durasi' => 'nullable|date_format:H:i',
            'tgl_produksi' => 'nullable|date',
            'tgl_tayang' => 'nullable|date',
            'jam_tayang' => 'nullable|date_format:H:i',
            'produser_id' => 'required|exists:users,id',
            'deskripsi' => 'nullable|string',
            'sinopsis' => 'nullable|string',
            'tags' => 'nullable|string',
            'status' => 'required|in:Draft,Produksi,Editing,Siap Tayang,Sudah Tayang,Diarsipkan',
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();

        $program = Program::create($data);

        Log::catat('create', 'programs', $program->id, null, $program->toArray());

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil ditambahkan.');
    }

    public function show(Program $program)
    {
        $program->load('kategori', 'produser', 'creator', 'videos', 'dokumen');
        
        return view('programs.show', compact('program'));
    }

    public function edit(Program $program)
    {
        $kategoris = KategoriProgram::active()->ordered()->get();
        $produsers = User::role('Produser')->active()->get();
        
        return view('programs.edit', compact('program', 'kategoris', 'produsers'));
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_program,id',
            'jenis' => 'required|in:Live,Rekaman',
            'durasi' => 'nullable|date_format:H:i',
            'tgl_produksi' => 'nullable|date',
            'tgl_tayang' => 'nullable|date',
            'jam_tayang' => 'nullable|date_format:H:i',
            'produser_id' => 'required|exists:users,id',
            'deskripsi' => 'nullable|string',
            'sinopsis' => 'nullable|string',
            'tags' => 'nullable|string',
            'status' => 'required|in:Draft,Produksi,Editing,Siap Tayang,Sudah Tayang,Diarsipkan',
        ]);

        $dataLama = $program->toArray();
        $data = $request->all();
        $data['updated_by'] = auth()->id();

        $program->update($data);

        Log::catat('update', 'programs', $program->id, $dataLama, $program->toArray());

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        $dataLama = $program->toArray();

        // Hapus video terkait
        foreach ($program->videos as $video) {
            Storage::delete('public/' . $video->path);
            if ($video->thumbnail) {
                Storage::delete('public/' . $video->thumbnail);
            }
            $video->delete();
        }

        // Hapus dokumen terkait
        foreach ($program->dokumen as $dokumen) {
            Storage::delete('public/' . $dokumen->path);
            $dokumen->delete();
        }

        $program->delete();

        Log::catat('delete', 'programs', $program->id, $dataLama);

        return redirect()->route('programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }

    public function uploadVideo(Request $request, Program $program)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/avi,video/mov,video/mpeg|max:512000',
            'keterangan' => 'nullable|string',
        ]);

        $file = $request->file('video');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('public/videos/programs', $namaFile);

        // Get video info using ffprobe (if available)
        $durasi = null;
        $resolusi = null;
        $bitrate = null;

        Video::create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => str_replace('public/', '', $path),
            'ukuran' => $file->getSize(),
            'durasi' => $durasi,
            'resolusi' => $resolusi,
            'bitrate' => $bitrate,
            'format' => $file->getClientOriginalExtension(),
            'tipe' => 'Program',
            'reference_id' => $program->id,
            'reference_type' => Program::class,
            'keterangan' => $request->keterangan,
            'uploaded_by' => auth()->id(),
        ]);

        Log::catat('upload_video', 'programs', $program->id);

        return redirect()->back()->with('success', 'Video berhasil diupload.');
    }

    public function uploadDokumen(Request $request, Program $program)
    {
        $request->validate([
            'dokumen' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt|max:10240',
            'kategori' => 'required|in:Naskah,Rundown,Script,Laporan,Surat,Memo,Kontrak,Lainnya',
            'keterangan' => 'nullable|string',
        ]);

        $file = $request->file('dokumen');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('public/dokumen/programs', $namaFile);

        Dokumen::create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => str_replace('public/', '', $path),
            'ukuran' => $file->getSize(),
            'ekstensi' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getMimeType(),
            'kategori' => $request->kategori,
            'tipe' => 'Program',
            'reference_id' => $program->id,
            'reference_type' => Program::class,
            'keterangan' => $request->keterangan,
            'uploaded_by' => auth()->id(),
        ]);

        Log::catat('upload_dokumen', 'programs', $program->id);

        return redirect()->back()->with('success', 'Dokumen berhasil diupload.');
    }
}
