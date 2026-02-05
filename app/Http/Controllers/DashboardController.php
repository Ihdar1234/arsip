<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\KategoriBerita;
use App\Models\KategoriProgram;
use App\Models\Log;
use App\Models\Program;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'total_program' => Program::count(),
            'total_berita' => Berita::count(),
            'total_video' => Video::count(),
            'total_dokumen' => Dokumen::count(),
            'total_user' => User::count(),
        ];

        // Program per status
        $programByStatus = Program::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Berita per status
        $beritaByStatus = Berita::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Program per kategori
        $programByKategori = KategoriProgram::withCount('programs')
            ->orderBy('programs_count', 'desc')
            ->take(5)
            ->get();

        // Berita per kategori
        $beritaByKategori = KategoriBerita::withCount('berita')
            ->orderBy('berita_count', 'desc')
            ->take(5)
            ->get();

        // Data 7 hari terakhir
        $last7Days = collect(range(0, 6))->map(function ($days) {
            $date = Carbon::now()->subDays($days);
            return [
                'tanggal' => $date->format('Y-m-d'),
                'label' => $date->format('D'),
                'program' => Program::whereDate('created_at', $date)->count(),
                'berita' => Berita::whereDate('created_at', $date)->count(),
            ];
        })->reverse()->values();

        // Program terbaru
        $programTerbaru = Program::with('kategori', 'produser')
            ->latest()
            ->take(5)
            ->get();

        // Berita terbaru
        $beritaTerbaru = Berita::with('kategori', 'reporter')
            ->latest()
            ->take(5)
            ->get();

        // Aktivitas terbaru
        $aktivitasTerbaru = Log::with('user')
            ->recent(10)
            ->get();

        // Storage usage
        $videoSize = Video::sum('ukuran');
        $dokumenSize = Dokumen::sum('ukuran');
        $totalSize = $videoSize + $dokumenSize;

        return view('dashboard.index', compact(
            'stats',
            'programByStatus',
            'beritaByStatus',
            'programByKategori',
            'beritaByKategori',
            'last7Days',
            'programTerbaru',
            'beritaTerbaru',
            'aktivitasTerbaru',
            'videoSize',
            'dokumenSize',
            'totalSize'
        ));
    }
}
