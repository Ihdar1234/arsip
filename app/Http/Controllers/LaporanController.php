<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Dokumen;
use App\Models\Program;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProgramExport;
use App\Exports\BeritaExport;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function program(Request $request)
    {
        $query = Program::with('kategori', 'produser');

        // Filter tanggal
        if ($request->filled('tgl_dari') && $request->filled('tgl_sampai')) {
            $query->dateRange($request->tgl_dari, $request->tgl_sampai);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->byKategori($request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $programs = $query->latest()->get();

        if ($request->format == 'pdf') {
            $pdf = PDF::loadView('laporan.program_pdf', compact('programs'));
            return $pdf->download('laporan-program-' . date('Ymd') . '.pdf');
        }

        if ($request->format == 'excel') {
            return Excel::download(new ProgramExport($programs), 'laporan-program-' . date('Ymd') . '.xlsx');
        }

        return view('laporan.program', compact('programs'));
    }

    public function berita(Request $request)
    {
        $query = Berita::with('kategori', 'reporter');

        // Filter tanggal
        if ($request->filled('tgl_dari') && $request->filled('tgl_sampai')) {
            $query->dateRange($request->tgl_dari, $request->tgl_sampai);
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

        $beritas = $query->latest()->get();

        if ($request->format == 'pdf') {
            $pdf = PDF::loadView('laporan.berita_pdf', compact('beritas'));
            return $pdf->download('laporan-berita-' . date('Ymd') . '.pdf');
        }

        if ($request->format == 'excel') {
            return Excel::download(new BeritaExport($beritas), 'laporan-berita-' . date('Ymd') . '.xlsx');
        }

        return view('laporan.berita', compact('beritas'));
    }

    public function statistik()
    {
        // Statistik per bulan
        $statistikBulanan = collect(range(1, 12))->map(function ($bulan) {
            return [
                'bulan' => Carbon::create()->month($bulan)->format('F'),
                'program' => Program::whereMonth('created_at', $bulan)->whereYear('created_at', date('Y'))->count(),
                'berita' => Berita::whereMonth('created_at', $bulan)->whereYear('created_at', date('Y'))->count(),
                'video' => Video::whereMonth('created_at', $bulan)->whereYear('created_at', date('Y'))->count(),
                'dokumen' => Dokumen::whereMonth('created_at', $bulan)->whereYear('created_at', date('Y'))->count(),
            ];
        });

        // Top reporter
        $topReporters = User::role('Reporter')
            ->withCount('berita')
            ->orderBy('berita_count', 'desc')
            ->take(10)
            ->get();

        // Top produser
        $topProdusers = User::role('Produser')
            ->withCount('programs')
            ->orderBy('programs_count', 'desc')
            ->take(10)
            ->get();

        // Storage usage
        $storageStats = [
            'video' => Video::sum('ukuran'),
            'dokumen' => Dokumen::sum('ukuran'),
        ];

        return view('laporan.statistik', compact(
            'statistikBulanan',
            'topReporters',
            'topProdusers',
            'storageStats'
        ));
    }
}
