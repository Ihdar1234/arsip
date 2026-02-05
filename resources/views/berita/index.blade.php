@extends('layouts.app')

@section('title', 'Berita - TVRI Arsip')
@section('page-title', 'Manajemen Berita')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Daftar Berita</h2>
        <p class="text-gray-500 mt-1">Kelola data berita TVRI</p>
    </div>
    <a href="{{ route('berita.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        <span>Tambah Berita</span>
    </a>
</div>

<!-- Filter Card -->
<div class="card mb-6">
    <form action="{{ route('berita.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="lg:col-span-2">
            <label class="form-label">Pencarian</label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="form-input pl-10" placeholder="Cari judul, lokasi, narasumber...">
            </div>
        </div>
        <div>
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-input">
                <option value="">Semua</option>
                @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Klasifikasi</label>
            <select name="klasifikasi" class="form-input">
                <option value="">Semua</option>
                <option value="Nasional" {{ request('klasifikasi') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                <option value="Daerah" {{ request('klasifikasi') == 'Daerah' ? 'selected' : '' }}>Daerah</option>
                <option value="Internasional" {{ request('klasifikasi') == 'Internasional' ? 'selected' : '' }}>Internasional</option>
            </select>
        </div>
        <div>
            <label class="form-label">Status</label>
            <select name="status" class="form-input">
                <option value="">Semua</option>
                <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                <option value="Editing" {{ request('status') == 'Editing' ? 'selected' : '' }}>Editing</option>
                <option value="Siap Tayang" {{ request('status') == 'Siap Tayang' ? 'selected' : '' }}>Siap Tayang</option>
                <option value="Sudah Tayang" {{ request('status') == 'Sudah Tayang' ? 'selected' : '' }}>Sudah Tayang</option>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="btn btn-primary w-full">
                <i class="fas fa-filter"></i>
                <span>Filter</span>
            </button>
        </div>
    </form>
</div>

<!-- Data Table -->
<div class="card overflow-hidden p-0">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Kode</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Judul</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Kategori</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Klasifikasi</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Reporter</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Tgl Liputan</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Status</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($beritas as $berita)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $berita->kode }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ Str::limit($berita->judul, 35) }}</div>
                        @if($berita->lokasi)
                        <div class="flex items-center gap-1 text-xs text-gray-500 mt-1">
                            <i class="fas fa-map-marker-alt"></i> {{ $berita->lokasi }}
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($berita->kategori)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium" 
                            style="background-color: {{ $berita->kategori->warna }}15; color: {{ $berita->kategori->warna }}">
                            {{ $berita->kategori->nama }}
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $klasifikasiStyles = match($berita->klasifikasi) {
                                'Nasional' => ['bg-red-50', 'text-red-700', 'fa-flag'],
                                'Internasional' => ['bg-violet-50', 'text-violet-700', 'fa-globe'],
                                default => ['bg-blue-50', 'text-blue-700', 'fa-map-marker-alt']
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium {{ $klasifikasiStyles[0] }} {{ $klasifikasiStyles[1] }}">
                            <i class="fas {{ $klasifikasiStyles[2] }} text-[10px]"></i>
                            {{ $berita->klasifikasi }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $berita->reporter->nama ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $berita->tgl_liputan->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $statusStyles = match($berita->status) {
                                'Draft' => ['bg-gray-100', 'text-gray-700', 'fa-pen'],
                                'Editing' => ['bg-blue-100', 'text-blue-700', 'fa-cut'],
                                'Siap Tayang' => ['bg-emerald-100', 'text-emerald-700', 'fa-check-circle'],
                                'Sudah Tayang' => ['bg-violet-100', 'text-violet-700', 'fa-play-circle'],
                                'Diarsipkan' => ['bg-gray-100', 'text-gray-500', 'fa-archive'],
                                default => ['bg-gray-100', 'text-gray-700', 'fa-circle']
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium {{ $statusStyles[0] }} {{ $statusStyles[1] }}">
                            <i class="fas {{ $statusStyles[2] }} text-[10px]"></i>
                            {{ $berita->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('berita.show', $berita) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors" title="Detail">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('berita.edit', $berita) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 transition-colors" title="Edit">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <form action="{{ route('berita.destroy', $berita) }}" method="POST" class="inline" 
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors" title="Hapus">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-inbox text-2xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-500 font-medium">Tidak ada data berita</p>
                            <p class="text-gray-400 text-sm mt-1">Silakan tambah berita baru</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($beritas->hasPages())
<div class="mt-6">
    {{ $beritas->links() }}
</div>
@endif
@endsection
