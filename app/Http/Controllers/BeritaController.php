<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\KategoriBerita;
use App\Models\Log;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::with('kategori', 'reporter');

        // Filter pencarian
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->byKategori($request->kategori);
        }

        // Filter klasifikasi
        if ($request->filled('klasifikasi')) {
            $query->byKlasifikasi($request->klasifikasi);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter tanggal
        if ($request->filled('tgl_dari') && $request->filled('tgl_sampai')) {
            $query->dateRange($request->tgl_dari, $request->tgl_sampai);
        }

        $beritas = $query->latest()->paginate(20)->withQueryString();
        $kategoris = KategoriBerita::active()->ordered()->get();

        return view('berita.index', compact('beritas', 'kategoris'));
    }

    public function create()
    {
        $kategoris = KategoriBerita::active()->ordered()->get();
        $reporters = User::role('Reporter')->active()->get();
        
        return view('berita.create', compact('kategoris', 'reporters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'lead' => 'nullable|string',
            'isi' => 'nullable|string',
            'kategori_id' => 'required|exists:kategori_berita,id',
            'klasifikasi' => 'required|in:Nasional,Daerah,Internasional',
            'reporter_id' => 'required|exists:users,id',
            'kameramen' => 'nullable|string|max:255',
            'narasumber' => 'nullable|string|max:255',
            'jabatan_narasumber' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'tgl_liputan' => 'required|date',
            'tgl_tayang' => 'nullable|date',
            'jam_tayang' => 'nullable|date_format:H:i',
            'status' => 'required|in:Draft,Editing,Siap Tayang,Sudah Tayang,Diarsipkan',
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();

        $berita = Berita::create($data);

        Log::catat('create', 'berita', $berita->id, null, $berita->toArray());

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(Berita $berita)
    {
        
    $berita->load('kategori', 'reporter', 'creator', 'videos', 'dokumen');
        
        return view('berita.show', compact('berita'));
    }

    public function edit(Berita $berita)
    {
        $kategoris = KategoriBerita::active()->ordered()->get();
        $reporters = User::role('Reporter')->active()->get();
        
        return view('berita.edit', compact('berita', 'kategoris', 'reporters'));
    }

    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'lead' => 'nullable|string',
            'isi' => 'nullable|string',
            'kategori_id' => 'required|exists:kategori_berita,id',
            'klasifikasi' => 'required|in:Nasional,Daerah,Internasional',
            'reporter_id' => 'required|exists:users,id',
            'kameramen' => 'nullable|string|max:255',
            'narasumber' => 'nullable|string|max:255',
            'jabatan_narasumber' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'tgl_liputan' => 'required|date',
            'tgl_tayang' => 'nullable|date',
            'jam_tayang' => 'nullable|date_format:H:i',
            'status' => 'required|in:Draft,Editing,Siap Tayang,Sudah Tayang,Diarsipkan',
        ]);

        $dataLama = $berita->toArray();
        $data = $request->all();
        $data['updated_by'] = auth()->id();

        $berita->update($data);

        Log::catat('update', 'berita', $berita->id, $dataLama, $berita->toArray());

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $dataLama = $berita->toArray();

        // Hapus video terkait
        foreach ($berita->videos as $video) {
            Storage::delete('public/' . $video->path);
            if ($video->thumbnail) {
                Storage::delete('public/' . $video->thumbnail);
            }
            $video->delete();
        }

        // Hapus dokumen terkait
        foreach ($berita->dokumen as $dokumen) {
            Storage::delete('public/' . $dokumen->path);
            $dokumen->delete();
        }

        $berita->delete();

        Log::catat('delete', 'berita', $berita->id, $dataLama);

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    public function uploadVideo(Request $request, Berita $berita)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/avi,video/mov,video/mpeg|max:512000',
            'keterangan' => 'nullable|string',
        ]);

        $file = $request->file('video');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('public/videos/berita', $namaFile);

        Video::create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => str_replace('public/', '', $path),
            'ukuran' => $file->getSize(),
            'format' => $file->getClientOriginalExtension(),
            'tipe' => 'Berita',
            'reference_id' => $berita->id,
            'reference_type' => Berita::class,
            'keterangan' => $request->keterangan,
            'uploaded_by' => auth()->id(),
        ]);

        Log::catat('upload_video', 'berita', $berita->id);

        return redirect()->back()->with('success', 'Video berhasil diupload.');
    }

    public function uploadDokumen(Request $request, Berita $berita)
    {
        $request->validate([
            'dokumen' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt|max:10240',
            'kategori' => 'required|in:Naskah,Rundown,Script,Laporan,Surat,Memo,Kontrak,Lainnya',
            'keterangan' => 'nullable|string',
        ]);

        $file = $request->file('dokumen');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('public/dokumen/berita', $namaFile);

        Dokumen::create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => str_replace('public/', '', $path),
            'ukuran' => $file->getSize(),
            'ekstensi' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getMimeType(),
            'kategori' => $request->kategori,
            'tipe' => 'Berita',
            'reference_id' => $berita->id,
            'reference_type' => Berita::class,
            'keterangan' => $request->keterangan,
            'uploaded_by' => auth()->id(),
        ]);

        Log::catat('upload_dokumen', 'berita', $berita->id);

        return redirect()->back()->with('success', 'Dokumen berhasil diupload.');
    }
}
