@extends('layouts.app')

@section('title', 'Edit Info Video - TVRI Arsip')
@section('page-title', 'Edit Info Video')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('videos.show', $video) }}" class="flex h-11 w-11 items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-tvri-600 shadow-sm transition-all">
            <i class="fas fa-chevron-left"></i>
        </a>
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Edit Informasi Video</h1>
    </div>

    <form action="{{ route('videos.update', $video) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="card space-y-5">
            <div>
                <label for="nama_file" class="form-label font-bold text-slate-700">Nama File Video <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input type="text" name="nama_file" id="nama_file" class="form-input pl-10" value="{{ old('nama_file', $video->nama_file) }}" required>
                    <i class="fas fa-file-signature absolute left-3 top-1/2 -translate-y-1/2 text-slate-300"></i>
                </div>
                @error('nama_file') <p class="mt-2 text-xs text-rose-500 font-bold">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tipe" class="form-label font-bold text-slate-700">Tipe / Kategori Video <span class="text-rose-500">*</span></label>
                <select name="tipe" id="tipe" class="form-input font-bold text-slate-700" required>
                    @foreach(['Program', 'Berita', 'Dokumenter', 'Iklan', 'Lainnya'] as $tipe)
                        <option value="{{ $tipe }}" {{ old('tipe', $video->tipe) == $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="keterangan" class="form-label font-bold text-slate-700">Keterangan Tambahan</label>
                <textarea name="keterangan" id="keterangan" rows="6" class="form-input" placeholder="Perbarui deskripsi video...">{{ old('keterangan', $video->keterangan) }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn btn-primary flex-1 py-4 shadow-xl shadow-tvri-200">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('videos.show', $video) }}" class="btn btn-secondary px-8">
                Batalkan
            </a>
        </div>
    </form>
</div>
@endsection