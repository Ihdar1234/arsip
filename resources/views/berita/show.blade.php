@extends('layouts.app')

@section('title', 'Detail Berita - TVRI Arsip')
@section('page-title', 'Detail Berita')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <a href="{{ route('berita.index') }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50 text-gray-400 hover:bg-tvri-50 hover:text-tvri-600 transition-all group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            </a>
            <div>
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="px-2 py-0.5 bg-tvri-100 text-tvri-700 text-[10px] font-bold rounded uppercase tracking-wider">{{ $berita->kode }}</span>
                    <span class="text-[10px] text-gray-400 font-medium">• Terakhir diperbarui {{ $berita->updated_at->diffForHumans() }}</span>
                </div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight">{{ $berita->judul }}</h1>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('berita.edit', $berita) }}" class="btn btn-secondary !bg-white">
                <i class="fas fa-edit"></i> Edit
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Cetak Dokumen
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div class="lg:col-span-3 space-y-6">
            <div class="card !p-0 overflow-hidden border-none shadow-sm">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-0 border-b border-gray-50">
                    <div class="p-5 border-r border-gray-50 hover:bg-gray-50/50 transition-colors">
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest mb-1">Tanggal Tayang</p>
                        <p class="text-sm font-semibold text-gray-700">{{ $berita->tgl_tayang ? date('d M Y', strtotime($berita->tgl_tayang)) : 'Belum Dijadwalkan' }}</p>
                    </div>
                    <div class="p-5 border-r border-gray-50 hover:bg-gray-50/50 transition-colors">
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest mb-1">Kategori Program</p>
                        <p class="text-sm font-semibold text-tvri-600">{{ $berita->kategori?->nama ?? 'Umum' }}</p>
                    </div>
                    <div class="p-5 hover:bg-gray-50/50 transition-colors col-span-2 md:col-span-1">
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest mb-1">Klasifikasi Wilayah</p>
                        <p class="text-sm font-semibold text-gray-700">
                            <i class="fas fa-globe-asia mr-1 text-gray-400"></i> {{ $berita->klasifikasi }}
                        </p>
                    </div>
                </div>

                <div class="p-8 md:p-10">
                    <div class="mb-10">
                        <h2 class="text-xs font-black text-tvri-600 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                            <span class="w-8 h-[2px] bg-tvri-600"></span> Lead Berita
                        </h2>
                        <div class="text-lg text-gray-700 leading-relaxed font-medium italic border-l-4 border-tvri-500 pl-6 py-2 bg-slate-50 rounded-r-xl">
                            "{{ $berita->lead ?: 'Tidak ada lead berita.' }}"
                        </div>
                    </div>

                    <div class="prose prose-slate max-w-none prose-headings:text-gray-900 prose-p:text-gray-600 prose-p:leading-extra-loose">
                        <h2 class="text-xs font-black text-tvri-600 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                            <span class="w-8 h-[2px] bg-tvri-600"></span> Naskah Lengkap
                        </h2>
                        <div class="bg-white p-6 rounded-xl border border-gray-50 shadow-inner text-gray-700 whitespace-pre-line font-serif text-lg leading-relaxed">
                            {{ $berita->isi ?: 'Naskah berita kosong.' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="card group hover:border-tvri-200 transition-all">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2 text-sm uppercase tracking-wider">
                            <div class="w-8 h-8 rounded-lg bg-tvri-100 text-tvri-600 flex items-center justify-center">
                                <i class="fas fa-video text-xs"></i>
                            </div>
                            Video Terkait
                        </h3>
                        <span class="text-[10px] font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded">{{ $berita->videos->count() }} File</span>
                    </div>
                    <div class="space-y-3">
                        @forelse($berita->videos as $video)
                            <div class="flex items-center p-3 rounded-xl border border-gray-50 bg-gray-50/30 group/item hover:bg-white hover:border-tvri-100 hover:shadow-sm transition-all">
                                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm text-tvri-500 mr-3">
                                    <i class="fas fa-play text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-gray-700 truncate mb-0.5">{{ $video->nama_file }}</p>
                                    <p class="text-[10px] text-gray-400 font-medium uppercase">{{ number_format($video->ukuran / 1048576, 2) }} MB • {{ $video->format }}</p>
                                </div>
                                <a href="{{ asset('storage/' . $video->path) }}" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-tvri-600 hover:text-white transition-all">
                                    <i class="fas fa-download text-xs"></i>
                                </a>
                            </div>
                        @empty
                            <div class="text-center py-8 border-2 border-dashed border-gray-50 rounded-2xl">
                                <p class="text-xs text-gray-400 italic">Belum ada video diunggah.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="card group hover:border-emerald-200 transition-all">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2 text-sm uppercase tracking-wider">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <i class="fas fa-file-alt text-xs"></i>
                            </div>
                            Dokumen Pendukung
                        </h3>
                        <span class="text-[10px] font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded">{{ $berita->dokumen->count() }} File</span>
                    </div>
                    <div class="space-y-3">
                        @forelse($berita->dokumen as $dok)
                            <div class="flex items-center p-3 rounded-xl border border-gray-50 bg-gray-50/30 hover:bg-white hover:border-emerald-100 hover:shadow-sm transition-all">
                                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm text-emerald-500 mr-3">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-gray-700 truncate mb-0.5">{{ $dok->nama_file }}</p>
                                    <p class="text-[10px] text-gray-400 font-medium uppercase">{{ $dok->kategori }} • {{ strtoupper($dok->ekstensi) }}</p>
                                </div>
                                <a href="{{ asset('storage/' . $dok->path) }}" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-emerald-600 hover:text-white transition-all">
                                    <i class="fas fa-external-link-alt text-xs"></i>
                                </a>
                            </div>
                        @empty
                            <div class="text-center py-8 border-2 border-dashed border-gray-50 rounded-2xl">
                                <p class="text-xs text-gray-400 italic">Belum ada dokumen lampiran.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card overflow-hidden !p-0 border-none shadow-sm">
                <div class="p-5 bg-gray-50 border-b border-gray-100">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Status & Validasi</h3>
                </div>
                <div class="p-6 space-y-6">
                    @php
                        $statusStyles = match($berita->status) {
                            'Draft' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'icon' => 'fa-file-signature'],
                            'Editing' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'icon' => 'fa-cut'],
                            'Siap Tayang' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'icon' => 'fa-check-double'],
                            'Sudah Tayang' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'icon' => 'fa-broadcast-tower'],
                            'Diarsipkan' => ['bg' => 'bg-slate-800', 'text' => 'text-white', 'icon' => 'fa-archive'],
                            default => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'icon' => 'fa-info-circle']
                        };
                    @endphp
                    <div class="flex items-center gap-4 p-4 rounded-2xl {{ $statusStyles['bg'] }} {{ $statusStyles['text'] }} shadow-inner">
                        <i class="fas {{ $statusStyles['icon'] }} text-xl"></i>
                        <span class="text-sm font-black uppercase tracking-widest">{{ $berita->status }}</span>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="group border-b border-gray-50 pb-3">
                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider mb-1">Reporter Utama</p>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-tvri-600 flex items-center justify-center text-[10px] text-white font-bold">
                                    {{ substr($berita->reporter?->nama, 0, 1) }}
                                </div>
                                <p class="text-sm font-bold text-gray-700">{{ $berita->reporter?->nama ?? 'Anonim' }}</p>
                            </div>
                        </div>
                        <div class="border-b border-gray-50 pb-3">
                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider mb-1">Kameramen</p>
                            <p class="text-sm font-bold text-gray-700"><i class="fas fa-camera mr-2 text-gray-300 text-xs"></i>{{ $berita->kameramen ?: '-' }}</p>
                        </div>
                        <div class="border-b border-gray-50 pb-3">
                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider mb-1">Narasumber</p>
                            <p class="text-sm font-bold text-gray-700"><i class="fas fa-microphone mr-2 text-gray-300 text-xs"></i>{{ $berita->narasumber ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider mb-1">Lokasi Liputan</p>
                            <p class="text-sm font-bold text-gray-700 text-tvri-600"><i class="fas fa-map-marker-alt mr-2 text-tvri-300 text-xs"></i>{{ $berita->lokasi ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card !p-0 bg-tvri-900 border-none shadow-xl relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="p-6 relative z-10 space-y-5">
                    <h3 class="text-[10px] font-black text-tvri-300 uppercase tracking-[0.2em] flex items-center gap-2">
                        <i class="fas fa-fingerprint"></i> Jejak Digital
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-tvri-200">
                                <i class="fas fa-user-edit text-xs"></i>
                            </div>
                            <div>
                                <p class="text-[9px] text-tvri-400 uppercase font-bold tracking-wider">Arsiparis</p>
                                <p class="text-xs font-bold text-white">{{ $berita->creator->nama ?? 'System' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-tvri-200">
                                <i class="fas fa-history text-xs"></i>
                            </div>
                            <div>
                                <p class="text-[9px] text-tvri-400 uppercase font-bold tracking-wider">Waktu Input</p>
                                <p class="text-xs font-bold text-white">{{ $berita->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection