<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokumen::with('uploader');

        // Filter pencarian
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->byKategori($request->kategori);
        }

        // Filter tipe
        if ($request->filled('tipe')) {
            $query->byTipe($request->tipe);
        }

        $dokumens = $query->latest()->paginate(20)->withQueryString();

        return view('dokumen.index', compact('dokumens'));
    }

    public function create()
    {
        return view('dokumen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'dokumen' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt|max:10240',
            'kategori' => 'required|in:Naskah,Rundown,Script,Laporan,Surat,Memo,Kontrak,Lainnya',
            'tipe' => 'required|in:Program,Berita,Umum',
            'keterangan' => 'nullable|string',
        ]);

        $file = $request->file('dokumen');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('public/dokumen', $namaFile);

        $dokumen = Dokumen::create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => str_replace('public/', '', $path),
            'ukuran' => $file->getSize(),
            'ekstensi' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getMimeType(),
            'kategori' => $request->kategori,
            'tipe' => $request->tipe,
            'keterangan' => $request->keterangan,
            'uploaded_by' => auth()->id(),
        ]);

        Log::catat('upload', 'dokumen', $dokumen->id);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diupload.');
    }

    public function show(Dokumen $dokumen)
    {
        $dokumen->load('uploader', 'reference');
        
        return view('dokumen.show', compact('dokumen'));
    }

    public function edit(Dokumen $dokumen)
    {
        return view('dokumen.edit', compact('dokumen'));
    }

    public function update(Request $request, Dokumen $dokumen)
    {
        $request->validate([
            'nama_file' => 'required|string|max:255',
            'kategori' => 'required|in:Naskah,Rundown,Script,Laporan,Surat,Memo,Kontrak,Lainnya',
            'tipe' => 'required|in:Program,Berita,Umum',
            'keterangan' => 'nullable|string',
        ]);

        $dataLama = $dokumen->toArray();
        
        $dokumen->update($request->only(['nama_file', 'kategori', 'tipe', 'keterangan']));

        Log::catat('update', 'dokumen', $dokumen->id, $dataLama, $dokumen->toArray());

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Dokumen $dokumen)
    {
        $dataLama = $dokumen->toArray();

        // Hapus file
        Storage::delete('public/' . $dokumen->path);

        $dokumen->delete();

        Log::catat('delete', 'dokumen', $dokumen->id, $dataLama);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    public function download(Dokumen $dokumen)
    {
        Log::catat('download', 'dokumen', $dokumen->id);

        return Storage::download('public/' . $dokumen->path, $dokumen->nama_file);
    }

    public function preview(Dokumen $dokumen)
    {
        $path = storage_path('app/public/' . $dokumen->path);
        
        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => $dokumen->mime_type,
            'Content-Disposition' => 'inline; filename="' . $dokumen->nama_file . '"'
        ]);
    }
}
