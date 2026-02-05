@extends('layouts.app')

@section('title', 'Video - TVRI Arsip')
@section('page-title', 'Manajemen Video')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Daftar Video</h2>
        <p class="text-gray-500 mt-1">Kelola data video arsip</p>
    </div>
    <a href="{{ route('videos.create') }}" class="btn btn-primary">
        <i class="fas fa-upload"></i>
        <span>Upload Video</span>
    </a>
</div>

<!-- Filter Card -->
<div class="card mb-6">
    <form action="{{ route('videos.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="form-input pl-10" placeholder="Cari nama video...">
            </div>
        </div>
        <div class="w-full sm:w-48">
            <select name="tipe" class="form-input">
                <option value="">Semua Tipe</option>
                <option value="Program" {{ request('tipe') == 'Program' ? 'selected' : '' }}>Program</option>
                <option value="Berita" {{ request('tipe') == 'Berita' ? 'selected' : '' }}>Berita</option>
                <option value="Dokumenter" {{ request('tipe') == 'Dokumenter' ? 'selected' : '' }}>Dokumenter</option>
                <option value="Iklan" {{ request('tipe') == 'Iklan' ? 'selected' : '' }}>Iklan</option>
                <option value="Lainnya" {{ request('tipe') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i>
            <span>Filter</span>
        </button>
    </form>
</div>

<!-- Video Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($videos as $video)
    <div class="card p-0 overflow-hidden hover:shadow-lg transition-shadow group">
        <div class="aspect-video bg-gray-900 relative overflow-hidden">
            @if($video->thumbnail)
            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->nama_file }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
            <div class="w-full h-full flex items-center justify-center">
                <i class="fas fa-play-circle text-5xl text-white/30"></i>
            </div>
            @endif
            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                <a href="{{ route('videos.show', $video) }}" class="w-14 h-14 bg-white/20 backdrop-blur rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-colors">
                    <i class="fas fa-play text-xl"></i>
                </a>
            </div>
            @if($video->durasi)
            <span class="absolute bottom-3 right-3 bg-black/70 text-white text-xs px-2 py-1 rounded">
                {{ $video->durasi }}
            </span>
            @endif
        </div>
        <div class="p-4">
            <h3 class="font-medium text-sm truncate" title="{{ $video->nama_file }}">{{ $video->nama_file }}</h3>
            <div class="flex items-center justify-between mt-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-violet-50 text-violet-700">
                    {{ $video->tipe }}
                </span>
                <span class="text-xs text-gray-500">{{ $video->ukuran_formatted }}</span>
            </div>
            <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100">
                <span class="text-xs text-gray-500">{{ $video->created_at->format('d/m/Y') }}</span>
                <div class="flex items-center gap-1">
                    <a href="{{ route('videos.show', $video) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors" title="Lihat">
                        <i class="fas fa-eye text-xs"></i>
                    </a>
                    <a href="{{ route('videos.download', $video) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 transition-colors" title="Download">
                        <i class="fas fa-download text-xs"></i>
                    </a>
                    <form action="{{ route('videos.destroy', $video) }}" method="POST" class="inline" 
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus video ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors" title="Hapus">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="card text-center py-16">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-video text-3xl text-gray-400"></i>
            </div>
            <p class="text-gray-500 font-medium text-lg">Tidak ada data video</p>
            <p class="text-gray-400 text-sm mt-1">Upload video untuk melihatnya di sini</p>
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($videos->hasPages())
<div class="mt-6">
    {{ $videos->links() }}
</div>
@endif
@endsection
