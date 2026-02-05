<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::with('uploader');

        // Filter pencarian
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter tipe
        if ($request->filled('tipe')) {
            $query->byTipe($request->tipe);
        }

        $videos = $query->latest()->paginate(20)->withQueryString();

        return view('videos.index', compact('videos'));
    }

    public function create()
    {
        return view('videos.create');
    }

    public function store(Request $request)
{
    $request->validate([
        // Tambahkan mimetypes video/quicktime untuk file .mov
        'video' => 'required|file|mimetypes:video/mp4,video/avi,video/mov,video/mpeg,video/quicktime|max:512000',
        'tipe' => 'required|in:Program,Berita,Dokumenter,Iklan,Lainnya',
        'keterangan' => 'nullable|string',
    ]);

    $file = $request->file('video');
    $namaFile = time() . '_' . $file->getClientOriginalName();
    
    // Simpan ke disk 'public' (otomatis ke storage/app/public/videos)
    $path = $file->storeAs('videos', $namaFile, 'public'); 

    $video = Video::create([
        'nama_file' => $file->getClientOriginalName(),
        'path' => $path, // Simpan 'videos/nama_file.mp4'
        'ukuran' => $file->getSize(),
        'format' => $file->getClientOriginalExtension(),
        'tipe' => $request->tipe,
        'keterangan' => $request->keterangan,
        'uploaded_by' => auth()->id(),
    ]);

    Log::catat('upload', 'videos', $video->id);

    return redirect()->route('videos.index')->with('success', 'Video berhasil diupload.');
}

    public function show(Video $video)
    {
        $video->load('uploader', 'reference');
        
        return view('videos.show', compact('video'));
    }

    public function edit(Video $video)
    {
        return view('videos.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $request->validate([
            'nama_file' => 'required|string|max:255',
            'tipe' => 'required|in:Program,Berita,Dokumenter,Iklan,Lainnya',
            'keterangan' => 'nullable|string',
        ]);

        $dataLama = $video->toArray();
        
        $video->update($request->only(['nama_file', 'tipe', 'keterangan']));

        Log::catat('update', 'videos', $video->id, $dataLama, $video->toArray());

        return redirect()->route('videos.index')
            ->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(Video $video)
    {
        $dataLama = $video->toArray();

        // Hapus file
        Storage::delete('public/' . $video->path);
        if ($video->thumbnail) {
            Storage::delete('public/' . $video->thumbnail);
        }

        $video->delete();

        Log::catat('delete', 'videos', $video->id, $dataLama);

        return redirect()->route('videos.index')
            ->with('success', 'Video berhasil dihapus.');
    }

    public function download(Video $video)
    {
        Log::catat('download', 'videos', $video->id);

        return Storage::download('public/' . $video->path, $video->nama_file);
    }

  public function stream(Video $video)
{
    $path = storage_path('app/public/' . $video->path);
    if (!file_exists($path)) abort(404);

    $size = filesize($path);
    $fp = fopen($path, 'rb');
    
    // 1. Bersihkan output buffer agar data video tidak korup
    if (ob_get_level()) ob_end_clean(); 

    $start = 0;
    $end = $size - 1;

    // 2. Tangani Header Range (Penting untuk tombol Play & Seek)
    if (isset($_SERVER['HTTP_RANGE'])) {
        list(, $range) = explode('=', $_SERVER['HTTP_RANGE'], 2);
        $range = explode('-', $range);
        $start = (int)$range[0];
        $end = (isset($range[1]) && is_numeric($range[1])) ? (int)$range[1] : $size - 1;

        header('HTTP/1.1 206 Partial Content');
        header("Content-Range: bytes $start-$end/$size");
    } else {
        header('HTTP/1.1 200 OK');
    }

    header('Accept-Ranges: bytes');
    header('Content-Type: video/mp4');
    header('Content-Length: ' . ($end - $start + 1));

    // 3. Kirim data video sesuai posisi (fseek)
    fseek($fp, $start);
    while (!feof($fp) && ($p = ftell($fp)) <= $end) {
        echo fread($fp, 1024 * 8);
        flush();
    }
    fclose($fp);
    exit;
}
}
