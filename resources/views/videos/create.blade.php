@extends('layouts.app')

@section('title', 'Upload Video - TVRI Arsip')
@section('page-title', 'Upload Video')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('videos.index') }}" class="flex h-10 w-10 items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-tvri-600 transition-all">
            <i class="fas fa-chevron-left"></i>
        </a>
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Upload Koleksi Video</h1>
    </div>

    <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-6">
                <div class="card">
                    <label class="form-label font-bold text-slate-700 mb-3 block">File Video <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <input type="file" name="video" id="video" class="hidden" accept="video/mp4,video/x-msvideo,video/quicktime,video/mpeg" required onchange="updateFileName(this)">
                        <label for="video" class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-slate-200 rounded-2xl bg-slate-50/50 cursor-pointer group-hover:bg-white group-hover:border-tvri-400 transition-all">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                <div class="w-16 h-16 bg-tvri-100 text-tvri-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-cloud-upload-alt text-2xl"></i>
                                </div>
                                <p class="mb-2 text-sm text-slate-700 font-bold" id="file-name-display">Klik untuk pilih file atau drag & drop</p>
                                <p class="text-[10px] text-slate-400 uppercase tracking-widest font-semibold">MP4, AVI, MOV, atau MPEG (Maks. 500MB)</p>
                            </div>
                        </label>
                    </div>
                    @error('video') <p class="mt-2 text-xs text-rose-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="card">
                    <label for="keterangan" class="form-label">Keterangan / Deskripsi Video</label>
                    <textarea name="keterangan" id="keterangan" rows="4" class="form-input" placeholder="Tambahkan informasi detail mengenai isi video ini...">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card border-l-4 border-tvri-600">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Metadata</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="tipe" class="form-label">Tipe Video <span class="text-rose-500">*</span></label>
                            <select name="tipe" id="tipe" class="form-input font-bold text-slate-700" required>
                                <option value="">Pilih Tipe</option>
                                @foreach(['Program', 'Berita', 'Dokumenter', 'Iklan', 'Lainnya'] as $tipe)
                                    <option value="{{ $tipe }}" {{ old('tipe') == $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full py-4 shadow-xl shadow-tvri-200 group">
                    <i class="fas fa-paper-plane group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                    Mulai Upload
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function updateFileName(input) {
        const display = document.getElementById('file-name-display');
        if (input.files && input.files.length > 0) {
            display.innerText = "File Terpilih: " + input.files[0].name;
            display.classList.add('text-tvri-600');
        }
    }
</script>
@endpush