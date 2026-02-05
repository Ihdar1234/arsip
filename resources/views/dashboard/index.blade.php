@extends('layouts.app')

@section('title', 'Dashboard - TVRI Arsip')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-6 mb-8">
    <div class="card bg-gradient-to-br from-blue-500 to-blue-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Program</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($stats['total_program']) }}</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-video text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="card bg-gradient-to-br from-emerald-500 to-emerald-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-emerald-100 text-sm font-medium">Total Berita</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($stats['total_berita']) }}</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-newspaper text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="card bg-gradient-to-br from-violet-500 to-violet-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-violet-100 text-sm font-medium">Total Video</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($stats['total_video']) }}</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-film text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="card bg-gradient-to-br from-amber-500 to-amber-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-amber-100 text-sm font-medium">Total Dokumen</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($stats['total_dokumen']) }}</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-file-lines text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="card bg-gradient-to-br from-rose-500 to-rose-600 text-white border-0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-rose-100 text-sm font-medium">Total User</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($stats['total_user']) }}</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Program Status Chart -->
    <div class="card">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Program</h3>
        <div class="h-64">
            <canvas id="programStatusChart"></canvas>
        </div>
    </div>
    
    <!-- Berita Status Chart -->
    <div class="card">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Berita</h3>
        <div class="h-64">
            <canvas id="beritaStatusChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Data Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Program Terbaru -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Program Terbaru</h3>
            <a href="{{ route('programs.index') }}" class="text-sm font-medium text-tvri-600 hover:text-tvri-700 flex items-center gap-1">
                Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="overflow-x-auto -mx-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Kode</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Judul</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Status</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($programTerbaru as $program)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $program->kode }}</td>
                        <td class="px-6 py-3 text-sm text-gray-700">{{ Str::limit($program->judul, 30) }}</td>
                        <td class="px-6 py-3">
                            @php
                                $badgeClass = match($program->status) {
                                    'Draft' => 'bg-gray-100 text-gray-700',
                                    'Produksi' => 'bg-amber-100 text-amber-700',
                                    'Editing' => 'bg-blue-100 text-blue-700',
                                    'Siap Tayang' => 'bg-emerald-100 text-emerald-700',
                                    'Sudah Tayang' => 'bg-violet-100 text-violet-700',
                                    'Diarsipkan' => 'bg-gray-100 text-gray-500',
                                    default => 'bg-gray-100 text-gray-700'
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">{{ $program->status }}</span>
                        </td>
                        <td class="px-6 py-3 text-sm text-gray-500">{{ $program->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                            <p>Tidak ada data</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Berita Terbaru -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Berita Terbaru</h3>
            <a href="{{ route('berita.index') }}" class="text-sm font-medium text-tvri-600 hover:text-tvri-700 flex items-center gap-1">
                Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="overflow-x-auto -mx-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Kode</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Judul</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Status</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($beritaTerbaru as $berita)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $berita->kode }}</td>
                        <td class="px-6 py-3 text-sm text-gray-700">{{ Str::limit($berita->judul, 30) }}</td>
                        <td class="px-6 py-3">
                            @php
                                $badgeClass = match($berita->status) {
                                    'Draft' => 'bg-gray-100 text-gray-700',
                                    'Editing' => 'bg-blue-100 text-blue-700',
                                    'Siap Tayang' => 'bg-emerald-100 text-emerald-700',
                                    'Sudah Tayang' => 'bg-violet-100 text-violet-700',
                                    'Diarsipkan' => 'bg-gray-100 text-gray-500',
                                    default => 'bg-gray-100 text-gray-700'
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">{{ $berita->status }}</span>
                        </td>
                        <td class="px-6 py-3 text-sm text-gray-500">{{ $berita->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                            <p>Tidak ada data</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Storage & Activity Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Storage Usage -->
    <div class="card">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Penggunaan Storage</h3>
        <div class="space-y-5">
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-600 flex items-center gap-2">
                        <i class="fas fa-film text-violet-500"></i> Video
                    </span>
                    <span class="text-sm font-semibold text-gray-900">{{ number_format($videoSize / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2.5">
                    <div class="bg-violet-500 h-2.5 rounded-full transition-all duration-500" style="width: 70%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-600 flex items-center gap-2">
                        <i class="fas fa-file-lines text-amber-500"></i> Dokumen
                    </span>
                    <span class="text-sm font-semibold text-gray-900">{{ number_format($dokumenSize / 1024 / 1024, 2) }} MB</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2.5">
                    <div class="bg-amber-500 h-2.5 rounded-full transition-all duration-500" style="width: 30%"></div>
                </div>
            </div>
            <div class="pt-4 border-t border-gray-100">
                <div class="flex justify-between items-center">
                    <span class="text-sm font-medium text-gray-700">Total Penggunaan</span>
                    <span class="text-lg font-bold text-gray-900">{{ number_format($totalSize / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Aktivitas Terbaru -->
    <div class="card lg:col-span-2">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Aktivitas Terbaru</h3>
        <div class="space-y-4 max-h-72 overflow-y-auto scrollbar-thin pr-2">
            @forelse($aktivitasTerbaru as $log)
            <div class="flex items-start gap-4 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                <div class="w-10 h-10 rounded-xl bg-tvri-50 text-tvri-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-900">
                        <span class="font-medium">{{ $log->user->nama ?? 'System' }}</span>
                        <span class="text-gray-600">{{ $log->aksi }}</span>
                        <span class="text-gray-500">{{ $log->tabel }}</span>
                    </p>
                    <p class="text-xs text-gray-400 mt-1">{{ $log->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-history text-3xl mb-2 text-gray-300"></i>
                <p>Belum ada aktivitas</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Program Status Chart
    const programCtx = document.getElementById('programStatusChart').getContext('2d');
    new Chart(programCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($programByStatus->keys()) !!},
            datasets: [{
                data: {!! json_encode($programByStatus->values()) !!},
                backgroundColor: [
                    '#6B7280',
                    '#F59E0B',
                    '#3B82F6',
                    '#10B981',
                    '#8B5CF6',
                    '#9CA3AF'
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 12 }
                    }
                }
            },
            cutout: '70%'
        }
    });
    
    // Berita Status Chart
    const beritaCtx = document.getElementById('beritaStatusChart').getContext('2d');
    new Chart(beritaCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($beritaByStatus->keys()) !!},
            datasets: [{
                data: {!! json_encode($beritaByStatus->values()) !!},
                backgroundColor: [
                    '#6B7280',
                    '#3B82F6',
                    '#10B981',
                    '#8B5CF6',
                    '#9CA3AF'
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 12 }
                    }
                }
            },
            cutout: '70%'
        }
    });
</script>
@endpush
@endsection
