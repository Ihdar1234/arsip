@extends('layouts.app')

@section('title', 'Laporan - TVRI Arsip')
@section('page-title', 'Laporan & Statistik')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Laporan & Statistik</h2>
    <p class="text-gray-500 mt-1">Generate laporan dan lihat statistik arsip</p>
</div>

<!-- Report Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Laporan Program -->
    <div class="card hover:shadow-lg transition-shadow">
        <div class="flex items-center gap-4 mb-5">
            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white flex items-center justify-center flex-shrink-0">
                <i class="fas fa-video text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Laporan Program</h3>
                <p class="text-sm text-gray-500">Export data program</p>
            </div>
        </div>
        <form action="{{ route('laporan.program') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-medium text-gray-600 mb-1.5 block">Dari Tanggal</label>
                    <input type="date" name="tgl_dari" class="form-input text-sm">
                </div>
                <div>
                    <label class="text-xs font-medium text-gray-600 mb-1.5 block">Sampai Tanggal</label>
                    <input type="date" name="tgl_sampai" class="form-input text-sm">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" name="format" value="pdf" class="flex-1 btn btn-danger text-sm py-2">
                    <i class="fas fa-file-pdf"></i>
                    <span>PDF</span>
                </button>
                <button type="submit" name="format" value="excel" class="flex-1 btn btn-success text-sm py-2">
                    <i class="fas fa-file-excel"></i>
                    <span>Excel</span>
                </button>
            </div>
        </form>
    </div>
    
    <!-- Laporan Berita -->
    <div class="card hover:shadow-lg transition-shadow">
        <div class="flex items-center gap-4 mb-5">
            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white flex items-center justify-center flex-shrink-0">
                <i class="fas fa-newspaper text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Laporan Berita</h3>
                <p class="text-sm text-gray-500">Export data berita</p>
            </div>
        </div>
        <form action="{{ route('laporan.berita') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-medium text-gray-600 mb-1.5 block">Dari Tanggal</label>
                    <input type="date" name="tgl_dari" class="form-input text-sm">
                </div>
                <div>
                    <label class="text-xs font-medium text-gray-600 mb-1.5 block">Sampai Tanggal</label>
                    <input type="date" name="tgl_sampai" class="form-input text-sm">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" name="format" value="pdf" class="flex-1 btn btn-danger text-sm py-2">
                    <i class="fas fa-file-pdf"></i>
                    <span>PDF</span>
                </button>
                <button type="submit" name="format" value="excel" class="flex-1 btn btn-success text-sm py-2">
                    <i class="fas fa-file-excel"></i>
                    <span>Excel</span>
                </button>
            </div>
        </form>
    </div>
    
    <!-- Statistik -->
    <div class="card hover:shadow-lg transition-shadow">
        <div class="flex items-center gap-4 mb-5">
            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-violet-500 to-violet-600 text-white flex items-center justify-center flex-shrink-0">
                <i class="fas fa-chart-pie text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Statistik</h3>
                <p class="text-sm text-gray-500">Lihat statistik lengkap</p>
            </div>
        </div>
        <a href="{{ route('laporan.statistik') }}" class="btn btn-primary w-full">
            <i class="fas fa-chart-bar"></i>
            <span>Lihat Statistik</span>
        </a>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
    <div class="card bg-gradient-to-br from-blue-500 to-blue-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Program</p>
                <p class="text-3xl font-bold mt-1">{{ number_format(\App\Models\Program::count()) }}</p>
            </div>
            <i class="fas fa-video text-4xl text-white/20"></i>
        </div>
    </div>
    <div class="card bg-gradient-to-br from-emerald-500 to-emerald-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-emerald-100 text-sm font-medium">Total Berita</p>
                <p class="text-3xl font-bold mt-1">{{ number_format(\App\Models\Berita::count()) }}</p>
            </div>
            <i class="fas fa-newspaper text-4xl text-white/20"></i>
        </div>
    </div>
    <div class="card bg-gradient-to-br from-violet-500 to-violet-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-violet-100 text-sm font-medium">Total Video</p>
                <p class="text-3xl font-bold mt-1">{{ number_format(\App\Models\Video::count()) }}</p>
            </div>
            <i class="fas fa-film text-4xl text-white/20"></i>
        </div>
    </div>
    <div class="card bg-gradient-to-br from-amber-500 to-amber-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-amber-100 text-sm font-medium">Total Dokumen</p>
                <p class="text-3xl font-bold mt-1">{{ number_format(\App\Models\Dokumen::count()) }}</p>
            </div>
            <i class="fas fa-file-lines text-4xl text-white/20"></i>
        </div>
    </div>
</div>
@endsection
