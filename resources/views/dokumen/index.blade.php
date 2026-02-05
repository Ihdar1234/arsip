@extends('layouts.app')

@section('title', 'Dokumen - TVRI Arsip')
@section('page-title', 'Manajemen Dokumen')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Daftar Dokumen</h2>
        <p class="text-gray-500 mt-1">Kelola data dokumen arsip</p>
    </div>
    <a href="{{ route('dokumen.create') }}" class="btn btn-primary">
        <i class="fas fa-upload"></i>
        <span>Upload Dokumen</span>
    </a>
</div>

<!-- Filter Card -->
<div class="card mb-6">
    <form action="{{ route('dokumen.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="form-input pl-10" placeholder="Cari nama dokumen...">
            </div>
        </div>
        <div class="w-full sm:w-44">
            <select name="kategori" class="form-input">
                <option value="">Semua Kategori</option>
                <option value="Naskah" {{ request('kategori') == 'Naskah' ? 'selected' : '' }}>Naskah</option>
                <option value="Rundown" {{ request('kategori') == 'Rundown' ? 'selected' : '' }}>Rundown</option>
                <option value="Script" {{ request('kategori') == 'Script' ? 'selected' : '' }}>Script</option>
                <option value="Laporan" {{ request('kategori') == 'Laporan' ? 'selected' : '' }}>Laporan</option>
                <option value="Surat" {{ request('kategori') == 'Surat' ? 'selected' : '' }}>Surat</option>
                <option value="Memo" {{ request('kategori') == 'Memo' ? 'selected' : '' }}>Memo</option>
                <option value="Kontrak" {{ request('kategori') == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                <option value="Lainnya" {{ request('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <div class="w-full sm:w-40">
            <select name="tipe" class="form-input">
                <option value="">Semua Tipe</option>
                <option value="Program" {{ request('tipe') == 'Program' ? 'selected' : '' }}>Program</option>
                <option value="Berita" {{ request('tipe') == 'Berita' ? 'selected' : '' }}>Berita</option>
                <option value="Umum" {{ request('tipe') == 'Umum' ? 'selected' : '' }}>Umum</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i>
            <span>Filter</span>
        </button>
    </form>
</div>

<!-- Dokumen List -->
<div class="space-y-3">
    @forelse($dokumens as $dokumen)
    <div class="card p-0 overflow-hidden hover:shadow-md transition-shadow">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 sm:p-5 gap-4">
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                    @if($dokumen->is_image)
                    <img src="{{ $dokumen->file_url }}" alt="" class="w-full h-full object-cover rounded-xl">
                    @elseif($dokumen->is_pdf)
                    <i class="fas fa-file-pdf text-2xl text-red-500"></i>
                    @elseif(in_array(strtolower($dokumen->ekstensi), ['doc', 'docx']))
                    <i class="fas fa-file-word text-2xl text-blue-500"></i>
                    @elseif(in_array(strtolower($dokumen->ekstensi), ['xls', 'xlsx']))
                    <i class="fas fa-file-excel text-2xl text-emerald-500"></i>
                    @elseif(in_array(strtolower($dokumen->ekstensi), ['ppt', 'pptx']))
                    <i class="fas fa-file-powerpoint text-2xl text-orange-500"></i>
                    @else
                    <i class="fas fa-file text-2xl text-gray-400"></i>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-medium text-gray-900 truncate" title="{{ $dokumen->nama_file }}">{{ $dokumen->nama_file }}</h4>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700">
                            {{ $dokumen->kategori }}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">
                            {{ $dokumen->tipe }}
                        </span>
                        <span class="text-xs text-gray-500 flex items-center gap-1">
                            <i class="fas fa-hdd text-[10px]"></i> {{ $dokumen->ukuran_formatted }}
                        </span>
                        <span class="text-xs text-gray-500 flex items-center gap-1">
                            <i class="fas fa-user text-[10px]"></i> {{ $dokumen->uploader->nama ?? '-' }}
                        </span>
                        <span class="text-xs text-gray-500 flex items-center gap-1">
                            <i class="fas fa-calendar text-[10px]"></i> {{ $dokumen->created_at->format('d/m/Y') }}
                        </span>
                    </div>
                    @if($dokumen->keterangan)
                    <p class="text-sm text-gray-600 mt-2 line-clamp-1">{{ $dokumen->keterangan }}</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('dokumen.show', $dokumen) }}" class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors" title="Detail">
                    <i class="fas fa-eye text-sm"></i>
                </a>
                <a href="{{ route('dokumen.preview', $dokumen) }}" target="_blank" class="w-9 h-9 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 transition-colors" title="Preview">
                    <i class="fas fa-external-link-alt text-sm"></i>
                </a>
                <a href="{{ route('dokumen.download', $dokumen) }}" class="w-9 h-9 flex items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 transition-colors" title="Download">
                    <i class="fas fa-download text-sm"></i>
                </a>
                <form action="{{ route('dokumen.destroy', $dokumen) }}" method="POST" class="inline" 
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors" title="Hapus">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card text-center py-16">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-file-lines text-3xl text-gray-400"></i>
        </div>
        <p class="text-gray-500 font-medium text-lg">Tidak ada data dokumen</p>
        <p class="text-gray-400 text-sm mt-1">Upload dokumen untuk melihatnya di sini</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($dokumens->hasPages())
<div class="mt-6">
    {{ $dokumens->links() }}
</div>
@endif
@endsection
