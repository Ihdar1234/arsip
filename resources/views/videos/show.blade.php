@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
<style>
    :root { --plyr-color-main: #003366; }
    .video-wrapper {
        background: #000;
        border-radius: 1.5rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        overflow: hidden;
    }
    /* Memastikan tombol fullscreen muncul dengan benar */
    .plyr--fullscreen-enabled [data-plyr="fullscreen"] { display: flex; }
</style>
@endpush

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 space-y-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('videos.index') }}" class="h-10 w-10 flex items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-400 hover:text-tvri-600 transition-all shadow-sm">
                <i class="fas fa-chevron-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">{{ $video->nama_file }}</h1>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ $video->tipe }} • {{ number_format($video->ukuran / 1048576, 2) }} MB</p>
            </div>
        </div>
        <a href="{{ route('videos.download', $video) }}" class="btn btn-primary shadow-lg shadow-tvri-100">
            <i class="fas fa-download mr-2"></i> Download Video
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 text-white">
        <div class="lg:col-span-2">
            <div class="video-wrapper">
                <video id="player" playsinline controls class="js-player">
                    <source src="{{ route('videos.stream', $video) }}" type="video/mp4" />
                </video>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm text-gray-800">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Detail Arsip</h3>
                <div class="space-y-4">
                    <div class="flex justify-between pb-3 border-b border-gray-50">
                        <span class="text-xs font-bold text-gray-400 uppercase">Format</span>
                        <span class="text-sm font-black text-tvri-600 uppercase">{{ $video->format }}</span>
                    </div>
                    <div class="flex justify-between pb-3 border-b border-gray-50">
                        <span class="text-xs font-bold text-gray-400 uppercase">Uploader</span>
                        <span class="text-sm font-black">{{ $video->uploader->nama }}</span>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-gray-400 uppercase mb-2 block">Keterangan</span>
                        <p class="text-sm text-gray-600 leading-relaxed italic">
                            {{ $video->keterangan ?: 'Tidak ada deskripsi.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const player = new Plyr('#player', {
            controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'settings', 'fullscreen'],
            fullscreen: { enabled: true, fallback: true, iosNative: true },
            tooltips: { controls: true, seek: true }
        });

        // Autoplay Fix (Browser sering memblokir autoplay dengan suara)
        player.on('ready', (event) => {
            console.log('Video Siap Diputar');
        });
    });
</script>
@endpush