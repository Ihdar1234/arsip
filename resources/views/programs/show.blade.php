@extends('layouts.app')

@section('title', 'Detail Program - TVRI Arsip')
@section('page-title', 'Detail Program')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">{{ $program->judul }}</h2>
        <p class="text-gray-500 mt-1 font-mono">{{ $program->kode }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('programs.edit', $program) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i>
            <span>Edit</span>
        </a>
        <a href="{{ route('programs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Info Program -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Detail Card -->
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fas fa-info-circle text-tvri-500"></i> Informasi Program
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Kategori</p>
                    <p class="font-medium">
                        @if($program->kategori)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-sm" 
                            style="background-color: {{ $program->kategori->warna }}15; color: {{ $program->kategori->warna }}">
                            {{ $program->kategori->nama }}
                        </span>
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Jenis</p>
                    <p class="font-medium">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-sm {{ $program->jenis == 'Live' ? 'bg-red-50 text-red-700' : 'bg-blue-50 text-blue-700' }}">
                            <i class="fas {{ $program->jenis == 'Live' ? 'fa-broadcast-tower' : 'fa-video' }}"></i>
                            {{ $program->jenis }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Durasi</p>
                    <p class="font-medium text-gray-900">{{ $program->durasi ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Status</p>
                    <p class="font-medium">
                        @php
                            $statusStyles = match($program->status) {
                                'Draft' => ['bg-gray-100', 'text-gray-700'],
                                'Produksi' => ['bg-amber-100', 'text-amber-700'],
                                'Editing' => ['bg-blue-100', 'text-blue-700'],
                                'Siap Tayang' => ['bg-emerald-100', 'text-emerald-700'],
                                'Sudah Tayang' => ['bg-violet-100', 'text-violet-700'],
                                'Diarsipkan' => ['bg-gray-100', 'text-gray-500'],
                                default => ['bg-gray-100', 'text-gray-700']
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-sm font-medium {{ $statusStyles[0] }} {{ $statusStyles[1] }}">
                            {{ $program->status }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Tanggal Produksi</p>
                    <p class="font-medium text-gray-900">{{ $program->tgl_produksi ? $program->tgl_produksi->format('d/m/Y') : '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Tanggal Tayang</p>
                    <p class="font-medium text-gray-900">
                        {{ $program->tgl_tayang ? $program->tgl_tayang->format('d/m/Y') : '-' }}
                        @if($program->jam_tayang)
                        <span class="text-gray-500 text-sm">{{ $program->jam_tayang }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Produser</p>
                    <p class="font-medium text-gray-900">{{ $program->produser->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Dibuat Oleh</p>
                    <p class="font-medium text-gray-900">{{ $program->creator->nama ?? '-' }}</p>
                </div>
            </div>
            
            @if($program->tags)
            <div class="mt-5 pt-5 border-t border-gray-100">
                <p class="text-sm text-gray-500 mb-2">Tags</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(explode(',', $program->tags) as $tag)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-tvri-50 text-tvri-700 border border-tvri-100">
                        {{ trim($tag) }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
            
            @if($program->deskripsi)
            <div class="mt-5 pt-5 border-t border-gray-100">
                <p class="text-sm text-gray-500 mb-2">Deskripsi</p>
                <p class="text-gray-700 leading-relaxed">{{ $program->deskripsi }}</p>
            </div>
            @endif
            
            @if($program->sinopsis)
            <div class="mt-5 pt-5 border-t border-gray-100">
                <p class="text-sm text-gray-500 mb-2">Sinopsis</p>
                <p class="text-gray-700 leading-relaxed">{{ $program->sinopsis }}</p>
            </div>
            @endif
        </div>
        
        <!-- Video Section -->
        <div class="card">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-film text-violet-500"></i> Video
                </h3>
                <button onclick="document.getElementById('uploadVideoModal').classList.remove('hidden')" 
                    class="btn btn-primary text-sm">
                    <i class="fas fa-upload"></i>
                    <span>Upload Video</span>
                </button>
            </div>
            
            @if($program->videos->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($program->videos as $video)
                <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                    <div class="aspect-video bg-gray-900 rounded-lg mb-3 flex items-center justify-center relative group overflow-hidden">
                        @if($video->thumbnail)
                        <img src="{{ $video->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                        @else
                        <i class="fas fa-play-circle text-5xl text-white/30"></i>
                        @endif
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <button class="w-12 h-12 bg-white/20 backdrop-blur rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-colors">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                        @if($video->durasi)
                        <span class="absolute bottom-2 right-2 bg-black/70 text-white text-xs px-2 py-1 rounded">
                            {{ $video->durasi }}
                        </span>
                        @endif
                    </div>
                    <p class="font-medium text-sm truncate" title="{{ $video->nama_file }}">{{ $video->nama_file }}</p>
                    <div class="flex items-center justify-between mt-2 text-xs text-gray-500">
                        <span>{{ $video->ukuran_formatted }}</span>
                        <span class="uppercase">{{ $video->format }}</span>
                    </div>
                    @if($video->keterangan)
                    <p class="text-xs text-gray-600 mt-2 line-clamp-2">{{ $video->keterangan }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-video text-2xl text-gray-400"></i>
                </div>
                <p class="text-gray-500 font-medium">Belum ada video</p>
                <p class="text-gray-400 text-sm mt-1">Upload video untuk program ini</p>
            </div>
            @endif
        </div>
        
        <!-- Dokumen Section -->
        <div class="card">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-file-lines text-amber-500"></i> Dokumen
                </h3>
                <button onclick="document.getElementById('uploadDokumenModal').classList.remove('hidden')" 
                    class="btn btn-primary text-sm">
                    <i class="fas fa-upload"></i>
                    <span>Upload Dokumen</span>
                </button>
            </div>
            
            @if($program->dokumen->count() > 0)
            <div class="space-y-3">
                @foreach($program->dokumen as $dokumen)
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-{{ $dokumen->icon }} text-xl text-gray-400"></i>
                        </div>
                        <div>
                            <p class="font-medium text-sm">{{ $dokumen->nama_file }}</p>
                            <div class="flex items-center gap-3 text-xs text-gray-500 mt-1">
                                <span class="px-2 py-0.5 bg-gray-100 rounded">{{ $dokumen->kategori }}</span>
                                <span>{{ $dokumen->ukuran_formatted }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('dokumen.download', $dokumen) }}" class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-file-lines text-2xl text-gray-400"></i>
                </div>
                <p class="text-gray-500 font-medium">Belum ada dokumen</p>
                <p class="text-gray-400 text-sm mt-1">Upload dokumen untuk program ini</p>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Sidebar Info -->
    <div class="space-y-6">
        <!-- Timeline -->
        <div class="card">
            <h3 class="text-lg font-semibold text-gray-900 mb-5 flex items-center gap-2">
                <i class="fas fa-clock text-tvri-500"></i> Timeline
            </h3>
            <div class="space-y-5">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-plus text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Dibuat</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $program->created_at->format('d/m/Y H:i') }}</p>
                        <p class="text-xs text-gray-600 mt-1">oleh {{ $program->creator->nama ?? '-' }}</p>
                    </div>
                </div>
                @if($program->updated_at != $program->created_at)
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-edit text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Terakhir Diupdate</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $program->updated_at->format('d/m/Y H:i') }}</p>
                        <p class="text-xs text-gray-600 mt-1">oleh {{ $program->updater->nama ?? '-' }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Upload Video Modal -->
<div id="uploadVideoModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-lg font-semibold text-gray-900">Upload Video</h3>
            <button onclick="document.getElementById('uploadVideoModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('programs.upload-video', $program) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="form-label">Pilih Video</label>
                <input type="file" name="video" accept="video/*" class="form-input" required>
                <p class="text-xs text-gray-500 mt-1.5">Maksimal 500MB. Format: MP4, AVI, MOV</p>
            </div>
            <div class="mb-5">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" rows="2" class="form-input resize-none" placeholder="Keterangan video (opsional)"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('uploadVideoModal').classList.add('hidden')" 
                    class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
        </form>
    </div>
</div>

<!-- Upload Dokumen Modal -->
<div id="uploadDokumenModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-lg font-semibold text-gray-900">Upload Dokumen</h3>
            <button onclick="document.getElementById('uploadDokumenModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('programs.upload-dokumen', $program) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="form-label">Pilih Dokumen</label>
                <input type="file" name="dokumen" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt" 
                    class="form-input" required>
                <p class="text-xs text-gray-500 mt-1.5">Maksimal 10MB</p>
            </div>
            <div class="mb-4">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-input" required>
                    <option value="Naskah">Naskah</option>
                    <option value="Rundown">Rundown</option>
                    <option value="Script">Script</option>
                    <option value="Laporan">Laporan</option>
                    <option value="Surat">Surat</option>
                    <option value="Memo">Memo</option>
                    <option value="Kontrak">Kontrak</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-5">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" rows="2" class="form-input resize-none" placeholder="Keterangan dokumen (opsional)"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('uploadDokumenModal').classList.add('hidden')" 
                    class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
        </form>
    </div>
</div>
@endsection
