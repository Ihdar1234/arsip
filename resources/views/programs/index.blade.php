@extends('layouts.app')

@section('title', 'Program - TVRI Arsip')
@section('page-title', 'Manajemen Program')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Daftar Program</h2>
        <p class="text-gray-500 mt-1">Kelola data program TVRI</p>
    </div>
    <a href="{{ route('programs.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        <span>Tambah Program</span>
    </a>
</div>

<!-- Filter Card -->
<div class="card mb-6">
    <form action="{{ route('programs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="lg:col-span-2">
            <label class="form-label">Pencarian</label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="form-input pl-10" placeholder="Cari judul, kode, tags...">
            </div>
        </div>
        <div>
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-input">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Status</label>
            <select name="status" class="form-input">
                <option value="">Semua Status</option>
                <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                <option value="Produksi" {{ request('status') == 'Produksi' ? 'selected' : '' }}>Produksi</option>
                <option value="Editing" {{ request('status') == 'Editing' ? 'selected' : '' }}>Editing</option>
                <option value="Siap Tayang" {{ request('status') == 'Siap Tayang' ? 'selected' : '' }}>Siap Tayang</option>
                <option value="Sudah Tayang" {{ request('status') == 'Sudah Tayang' ? 'selected' : '' }}>Sudah Tayang</option>
                <option value="Diarsipkan" {{ request('status') == 'Diarsipkan' ? 'selected' : '' }}>Diarsipkan</option>
            </select>
        </div>
        <div>
            <label class="form-label">Jenis</label>
            <select name="jenis" class="form-input">
                <option value="">Semua Jenis</option>
                <option value="Live" {{ request('jenis') == 'Live' ? 'selected' : '' }}>Live</option>
                <option value="Rekaman" {{ request('jenis') == 'Rekaman' ? 'selected' : '' }}>Rekaman</option>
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
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Jenis</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Tanggal Tayang</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Produser</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Status</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($programs as $program)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $program->kode }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ Str::limit($program->judul, 35) }}</div>
                        @if($program->tags)
                        <div class="flex flex-wrap gap-1 mt-1.5">
                            @foreach(array_slice(explode(',', $program->tags), 0, 3) as $tag)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-600">{{ trim($tag) }}</span>
                            @endforeach
                            @if(count(explode(',', $program->tags)) > 3)
                            <span class="text-[10px] text-gray-400">+{{ count(explode(',', $program->tags)) - 3 }}</span>
                            @endif
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($program->kategori)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium" 
                            style="background-color: {{ $program->kategori->warna }}15; color: {{ $program->kategori->warna }}">
                            {{ $program->kategori->nama }}
                        </span>
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium {{ $program->jenis == 'Live' ? 'bg-red-50 text-red-700' : 'bg-blue-50 text-blue-700' }}">
                            <i class="fas {{ $program->jenis == 'Live' ? 'fa-broadcast-tower' : 'fa-video' }} text-[10px]"></i>
                            {{ $program->jenis }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        @if($program->tgl_tayang)
                        <div>{{ $program->tgl_tayang->format('d/m/Y') }}</div>
                        @if($program->jam_tayang)
                        <div class="text-xs text-gray-400">{{ $program->jam_tayang }}</div>
                        @endif
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $program->produser->nama ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @php
                            $statusStyles = match($program->status) {
                                'Draft' => ['bg-gray-100', 'text-gray-700', 'fa-pen'],
                                'Produksi' => ['bg-amber-100', 'text-amber-700', 'fa-cog fa-spin'],
                                'Editing' => ['bg-blue-100', 'text-blue-700', 'fa-cut'],
                                'Siap Tayang' => ['bg-emerald-100', 'text-emerald-700', 'fa-check-circle'],
                                'Sudah Tayang' => ['bg-violet-100', 'text-violet-700', 'fa-play-circle'],
                                'Diarsipkan' => ['bg-gray-100', 'text-gray-500', 'fa-archive'],
                                default => ['bg-gray-100', 'text-gray-700', 'fa-circle']
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium {{ $statusStyles[0] }} {{ $statusStyles[1] }}">
                            <i class="fas {{ $statusStyles[2] }} text-[10px]"></i>
                            {{ $program->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('programs.show', $program) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors" title="Detail">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('programs.edit', $program) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 transition-colors" title="Edit">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <form action="{{ route('programs.destroy', $program) }}" method="POST" class="inline" 
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus program ini?')">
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
                            <p class="text-gray-500 font-medium">Tidak ada data program</p>
                            <p class="text-gray-400 text-sm mt-1">Silakan tambah program baru</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($programs->hasPages())
<div class="mt-6">
    {{ $programs->links() }}
</div>
@endif
@endsection
