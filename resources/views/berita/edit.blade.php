@extends('layouts.app')

@section('title', 'Edit Berita - TVRI Arsip')
@section('page-title', 'Edit Berita')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Perbarui Arsip Berita</h1>
            <p class="text-sm text-gray-500">Ubah data untuk berita: <span class="font-bold text-tvri-600">{{ $berita->kode }}</span></p>
        </div>
        <a href="{{ route('berita.show', $berita) }}" class="btn btn-secondary">
            <i class="fas fa-eye"></i> Lihat Detail
        </a>
    </div>

    <form action="{{ route('berita.update', $berita) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="space-y-4">
                        <div>
                            <label for="judul" class="form-label">Judul Berita <span class="text-red-500">*</span></label>
                            <input type="text" name="judul" id="judul" class="form-input" value="{{ old('judul', $berita->judul) }}" required>
                        </div>

                        <div>
                            <label for="lead" class="form-label">Lead Berita</label>
                            <textarea name="lead" id="lead" rows="3" class="form-input">{{ old('lead', $berita->lead) }}</textarea>
                        </div>

                        <div>
                            <label for="isi" class="form-label">Isi Berita / Script</label>
                            <textarea name="isi" id="isi" rows="10" class="form-input font-mono text-sm leading-relaxed">{{ old('isi', $berita->isi) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">Informasi Produksi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="reporter_id" class="form-label">Reporter <span class="text-red-500">*</span></label>
                            <select name="reporter_id" id="reporter_id" class="form-input" required>
                                @foreach($reporters as $reporter)
                                    <option value="{{ $reporter->id }}" {{ old('reporter_id', $berita->reporter_id) == $reporter->id ? 'selected' : '' }}>{{ $reporter->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="kameramen" class="form-label">Kameramen</label>
                            <input type="text" name="kameramen" id="kameramen" class="form-input" value="{{ old('kameramen', $berita->kameramen) }}">
                        </div>
                        <div>
                            <label for="narasumber" class="form-label">Nama Narasumber</label>
                            <input type="text" name="narasumber" id="narasumber" class="form-input" value="{{ old('narasumber', $berita->narasumber) }}">
                        </div>
                        <div>
                            <label for="jabatan_narasumber" class="form-label">Jabatan Narasumber</label>
                            <input type="text" name="jabatan_narasumber" id="jabatan_narasumber" class="form-input" value="{{ old('jabatan_narasumber', $berita->jabatan_narasumber) }}">
                        </div>
                        <div class="md:col-span-2">
                            <label for="lokasi" class="form-label">Lokasi Liputan</label>
                            <input type="text" name="lokasi" id="lokasi" class="form-input" value="{{ old('lokasi', $berita->lokasi) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card border-l-4 border-tvri-600">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">Status & Klasifikasi</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="status" class="form-label">Status <span class="text-red-500">*</span></label>
                            <select name="status" id="status" class="form-input font-bold text-tvri-700" required>
                                @foreach(['Draft', 'Editing', 'Siap Tayang', 'Sudah Tayang', 'Diarsipkan'] as $st)
                                    <option value="{{ $st }}" {{ old('status', $berita->status) == $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="kategori_id" class="form-label">Kategori <span class="text-red-500">*</span></label>
                            <select name="kategori_id" id="kategori_id" class="form-input" required>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $berita->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Klasifikasi <span class="text-red-500">*</span></label>
                            <div class="flex flex-col gap-2">
                                @foreach(['Nasional', 'Daerah', 'Internasional'] as $klas)
                                <label class="flex items-center gap-2 p-2 border border-gray-100 rounded-lg cursor-pointer hover:bg-gray-50">
                                    <input type="radio" name="klasifikasi" value="{{ $klas }}" {{ old('klasifikasi', $berita->klasifikasi) == $klas ? 'checked' : '' }}>
                                    <span class="text-sm">{{ $klas }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">Penanggalan</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="tgl_liputan" class="form-label">Tgl Liputan</label>
                            <input type="date" name="tgl_liputan" id="tgl_liputan" class="form-input" value="{{ old('tgl_liputan', $berita->tgl_liputan) }}" required>
                        </div>
                        <div>
                            <label for="tgl_tayang" class="form-label">Tgl Tayang</label>
                            <input type="date" name="tgl_tayang" id="tgl_tayang" class="form-input" value="{{ old('tgl_tayang', $berita->tgl_tayang) }}">
                        </div>
                        <div>
                            <label for="jam_tayang" class="form-label">Jam Tayang</label>
                            <input type="time" name="jam_tayang" id="jam_tayang" class="form-input" value="{{ old('jam_tayang', $berita->jam_tayang ? date('H:i', strtotime($berita->jam_tayang)) : '') }}">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="btn btn-primary w-full py-3 shadow-lg shadow-tvri-200">
                        <i class="fas fa-save"></i> Perbarui Arsip
                    </button>
                    <a href="{{ route('berita.index') }}" class="btn btn-secondary w-full text-center">Batalkan</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection