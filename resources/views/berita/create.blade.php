@extends('layouts.app')

@section('title', 'Tambah Berita Baru - TVRI Arsip')
@section('page-title', 'Tambah Berita')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Buat Berita Baru</h1>
            <p class="text-sm text-gray-500">Silakan isi formulir di bawah ini untuk mencatat arsip berita baru.</p>
        </div>
        <a href="{{ route('berita.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('berita.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="space-y-4">
                        <div>
                            <label for="judul" class="form-label">Judul Berita <span class="text-red-500">*</span></label>
                            <input type="text" name="judul" id="judul" class="form-input @error('judul') border-red-500 @enderror" value="{{ old('judul') }}" placeholder="Masukkan judul berita utama..." required>
                            @error('judul') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="lead" class="form-label">Lead Berita (Teras)</label>
                            <textarea name="lead" id="lead" rows="3" class="form-input" placeholder="Ringkasan singkat berita...">{{ old('lead') }}</textarea>
                        </div>

                        <div>
                            <label for="isi" class="form-label">Isi Berita / Script</label>
                            <textarea name="isi" id="isi" rows="8" class="form-input" placeholder="Tuliskan narasi lengkap atau naskah berita di sini...">{{ old('isi') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">Detail Produksi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="reporter_id" class="form-label">Reporter <span class="text-red-500">*</span></label>
                            <select name="reporter_id" id="reporter_id" class="form-input" required>
                                <option value="">Pilih Reporter</option>
                                @foreach($reporters as $reporter)
                                    <option value="{{ $reporter->id }}" {{ old('reporter_id') == $reporter->id ? 'selected' : '' }}>{{ $reporter->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="kameramen" class="form-label">Kameramen</label>
                            <input type="text" name="kameramen" id="kameramen" class="form-input" value="{{ old('kameramen') }}" placeholder="Nama kameramen...">
                        </div>
                        <div>
                            <label for="narasumber" class="form-label">Nama Narasumber</label>
                            <input type="text" name="narasumber" id="narasumber" class="form-input" value="{{ old('narasumber') }}" placeholder="Siapa yang diwawancarai?">
                        </div>
                        <div>
                            <label for="jabatan_narasumber" class="form-label">Jabatan Narasumber</label>
                            <input type="text" name="jabatan_narasumber" id="jabatan_narasumber" class="form-input" value="{{ old('jabatan_narasumber') }}" placeholder="Contoh: Pengamat Politik">
                        </div>
                        <div class="md:col-span-2">
                            <label for="lokasi" class="form-label">Lokasi Liputan</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                <input type="text" name="lokasi" id="lokasi" class="form-input pl-10" value="{{ old('lokasi') }}" placeholder="Contoh: Istana Negara, Jakarta">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">Pengarsipan</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="status" class="form-label">Status Alur Kerja <span class="text-red-500">*</span></label>
                            <select name="status" id="status" class="form-input bg-blue-50 border-blue-200" required>
                                <option value="Draft" {{ old('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                                <option value="Editing" {{ old('status') == 'Editing' ? 'selected' : '' }}>Editing</option>
                                <option value="Siap Tayang" {{ old('status') == 'Siap Tayang' ? 'selected' : '' }}>Siap Tayang</option>
                                <option value="Sudah Tayang" {{ old('status') == 'Sudah Tayang' ? 'selected' : '' }}>Sudah Tayang</option>
                                <option value="Diarsipkan" {{ old('status') == 'Diarsipkan' ? 'selected' : '' }}>Diarsipkan</option>
                            </select>
                        </div>

                        <div>
                            <label for="kategori_id" class="form-label">Kategori Berita <span class="text-red-500">*</span></label>
                            <select name="kategori_id" id="kategori_id" class="form-input" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="klasifikasi" class="form-label">Klasifikasi <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-1 gap-2">
                                @foreach(['Nasional', 'Daerah', 'Internasional'] as $klas)
                                <label class="flex items-center p-2 border border-gray-100 rounded-lg hover:bg-gray-50 cursor-pointer">
                                    <input type="radio" name="klasifikasi" value="{{ $klas }}" class="text-tvri-600 focus:ring-tvri-500" {{ old('klasifikasi') == $klas ? 'checked' : '' }} required>
                                    <span class="ml-2 text-sm text-gray-700">{{ $klas }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card text-sm">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">Penjadwalan</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="tgl_liputan" class="form-label">Tanggal Liputan <span class="text-red-500">*</span></label>
                            <input type="date" name="tgl_liputan" id="tgl_liputan" class="form-input" value="{{ old('tgl_liputan', date('Y-m-d')) }}" required>
                        </div>
                        <div>
                            <label for="tgl_tayang" class="form-label">Rencana Tayang</label>
                            <input type="date" name="tgl_tayang" id="tgl_tayang" class="form-input" value="{{ old('tgl_tayang') }}">
                        </div>
                        <div>
                            <label for="jam_tayang" class="form-label">Jam Tayang</label>
                            <input type="time" name="jam_tayang" id="jam_tayang" class="form-input" value="{{ old('jam_tayang') }}">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="btn btn-primary w-full py-3">
                        <i class="fas fa-save"></i> Simpan Arsip Berita
                    </button>
                    <button type="reset" class="btn btn-secondary w-full">
                        Reset Form
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection