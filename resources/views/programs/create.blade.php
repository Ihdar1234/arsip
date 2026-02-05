@extends('layouts.app')

@section('title', 'Tambah Program - TVRI Arsip')
@section('page-title', 'Tambah Program')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Tambah Program Baru</h2>
        <p class="text-gray-500 mt-1">Isi form berikut untuk menambahkan program</p>
    </div>
    <a href="{{ route('programs.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i>
        <span>Kembali</span>
    </a>
</div>

<div class="card">
    <form action="{{ route('programs.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul -->
            <div class="md:col-span-2">
                <label class="form-label">
                    Judul Program <span class="text-red-500">*</span>
                </label>
                <input type="text" name="judul" value="{{ old('judul') }}" 
                    class="form-input @error('judul') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" 
                    placeholder="Masukkan judul program" required>
                @error('judul')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Kategori -->
            <div>
                <label class="form-label">
                    Kategori <span class="text-red-500">*</span>
                </label>
                <select name="kategori_id" class="form-input @error('kategori_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                    @endforeach
                </select>
                @error('kategori_id')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Jenis -->
            <div>
                <label class="form-label">
                    Jenis <span class="text-red-500">*</span>
                </label>
                <select name="jenis" class="form-input @error('jenis') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                    <option value="Rekaman" {{ old('jenis') == 'Rekaman' ? 'selected' : '' }}>Rekaman</option>
                    <option value="Live" {{ old('jenis') == 'Live' ? 'selected' : '' }}>Live</option>
                </select>
                @error('jenis')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Durasi -->
            <div>
                <label class="form-label">Durasi</label>
                <input type="time" name="durasi" value="{{ old('durasi') }}" 
                    class="form-input @error('durasi') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                @error('durasi')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Produser -->
            <div>
                <label class="form-label">
                    Produser <span class="text-red-500">*</span>
                </label>
                <select name="produser_id" class="form-input @error('produser_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                    <option value="">Pilih Produser</option>
                    @foreach($produsers as $produser)
                    <option value="{{ $produser->id }}" {{ old('produser_id') == $produser->id ? 'selected' : '' }}>
                        {{ $produser->nama }}
                    </option>
                    @endforeach
                </select>
                @error('produser_id')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Tanggal Produksi -->
            <div>
                <label class="form-label">Tanggal Produksi</label>
                <input type="date" name="tgl_produksi" value="{{ old('tgl_produksi') }}" 
                    class="form-input @error('tgl_produksi') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                @error('tgl_produksi')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Tanggal Tayang -->
            <div>
                <label class="form-label">Tanggal Tayang</label>
                <input type="date" name="tgl_tayang" value="{{ old('tgl_tayang') }}" 
                    class="form-input @error('tgl_tayang') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                @error('tgl_tayang')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Jam Tayang -->
            <div>
                <label class="form-label">Jam Tayang</label>
                <input type="time" name="jam_tayang" value="{{ old('jam_tayang') }}" 
                    class="form-input @error('jam_tayang') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                @error('jam_tayang')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Status -->
            <div>
                <label class="form-label">
                    Status <span class="text-red-500">*</span>
                </label>
                <select name="status" class="form-input @error('status') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                    <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                    <option value="Produksi" {{ old('status') == 'Produksi' ? 'selected' : '' }}>Produksi</option>
                    <option value="Editing" {{ old('status') == 'Editing' ? 'selected' : '' }}>Editing</option>
                    <option value="Siap Tayang" {{ old('status') == 'Siap Tayang' ? 'selected' : '' }}>Siap Tayang</option>
                    <option value="Sudah Tayang" {{ old('status') == 'Sudah Tayang' ? 'selected' : '' }}>Sudah Tayang</option>
                    <option value="Diarsipkan" {{ old('status') == 'Diarsipkan' ? 'selected' : '' }}>Diarsipkan</option>
                </select>
                @error('status')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Tags -->
            <div class="md:col-span-2">
                <label class="form-label">Tags</label>
                <input type="text" name="tags" value="{{ old('tags') }}" 
                    class="form-input @error('tags') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" 
                    placeholder="Pisahkan dengan koma (contoh: dokumenter, edukasi, budaya)">
                @error('tags')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Deskripsi -->
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="4" 
                    class="form-input @error('deskripsi') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror resize-none" 
                    placeholder="Masukkan deskripsi program">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
            
            <!-- Sinopsis -->
            <div>
                <label class="form-label">Sinopsis</label>
                <textarea name="sinopsis" rows="4" 
                    class="form-input @error('sinopsis') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror resize-none" 
                    placeholder="Masukkan sinopsis program">{{ old('sinopsis') }}</textarea>
                @error('sinopsis')
                <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                    <i class="fas fa-exclamation-circle text-xs"></i> {{ $message }}
                </p>
                @enderror
            </div>
        </div>
        
        <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
            <a href="{{ route('programs.index') }}" class="btn btn-secondary order-2 sm:order-1">
                Batal
            </a>
            <button type="submit" class="btn btn-primary order-1 sm:order-2">
                <i class="fas fa-save"></i>
                <span>Simpan Program</span>
            </button>
        </div>
    </form>
</div>
@endsection
