<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengelola Materi AV TVRI Maluku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #d97706 100%);
        }

        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Seamless Running Text */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        .animate-marquee {
            display: flex;
            white-space: nowrap;
            animation: marquee 30s linear infinite;
            will-change: transform;
        }

        .hero-pattern {
            background-image:
                radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(217, 119, 6, 0.1) 0%, transparent 50%);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .section-divider {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6 0%, #d97706 100%);
            border-radius: 2px;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Page Section Utility */
        .page-section {
            display: none;
            animation: fadeIn 0.5s ease-out;
        }

        .page-section.active {
            display: block;
        }

        /* Category Button Active State */
        .cat-btn.active {
            background-color: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        /* Modal Styles */
        .modal {
            transition: opacity 0.25s ease;
        }
        
        body.modal-active {
            overflow: hidden;
        }

        /* Custom Toast Notification */
        #toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            pointer-events: none;
        }
        .toast {
            background: white;
            border-left: 4px solid #3b82f6;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            margin-top: 10px;
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            pointer-events: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .toast.show {
            transform: translateX(0);
        }
    </style>
</head>
<body class="h-full w-full overflow-auto bg-white">

    <div id="landing-page" class="page-section active w-full h-full bg-white">
        <nav class="fixed w-full bg-white/95 backdrop-blur-sm shadow-sm z-50">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <svg class="w-10 h-10" viewbox="0 0 40 40" fill="none">
                            <rect width="40" height="40" rx="8" fill="url(#logo-gradient)" />
                            <path d="M12 12h6v16h-6V12zm10 0h6v16h-6V12z" fill="white" />
                            <defs>
                                <lineargradient id="logo-gradient" x1="0" y1="0" x2="40" y2="40">
                                    <stop stop-color="#3b82f6" />
                                    <stop offset="1" stop-color="#d97706" />
                                </lineargradient>
                            </defs>
                        </svg>
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">TVRI Maluku</h1>
                            <p class="text-xs text-gray-600">Pengelola Materi AV</p>
                        </div>
                    </div>
                    <div class="hidden md:flex gap-8">
                        <a href="#tentang" class="text-gray-700 hover:text-blue-600 transition-colors font-medium">Beranda</a>
                        <a href="#" onclick="event.preventDefault(); showPage('page-siaran');" class="text-gray-700 hover:text-blue-600 transition-colors font-medium">Portal Arsip</a>
                        <a href="#konten" class="text-gray-700 hover:text-blue-600 transition-colors font-medium">Konten Digital</a>
                        <a href="#perpustakaan" class="text-gray-700 hover:text-blue-600 transition-colors font-medium">Perpustakaan</a>
                    </div>
                </div>
            </div>
        </nav>

        <div class="fixed w-full z-40 bg-gradient-to-r from-blue-900 via-indigo-900 to-blue-900 text-white overflow-hidden py-2 shadow-md border-b border-blue-800 flex items-center" style="top: 72px;">
            <div class="animate-marquee flex-shrink-0 items-center">
                <span class="mx-6 font-bold tracking-widest text-xs flex items-center">TVRI MALUKU WUJUDKAN PENGELOLA MATERI AUDIO VISUAL MODERN MELALUI PROGRAM SATU DATA MENUJU TRANSFORMASI DIGITAL DI TAHUN 2026</span>
                <span class="mx-6 text-amber-400 text-xs">✦</span>
                <span class="mx-6 font-bold tracking-widest text-xs">TVRI MALUKU SATU DATA TERINTEGRASI</span>
                <span class="mx-6 text-amber-400 text-xs">✦</span>
                <span class="mx-6 font-bold tracking-widest text-xs">AKSES ARSIP SIARAN & BERITA LEBIH MUDAH DAN CEPAT</span>
                <span class="mx-6 text-amber-400 text-xs">✦</span>
            </div>
            <div class="animate-marquee flex-shrink-0 items-center">
                <span class="mx-6 font-bold tracking-widest text-xs flex items-center">TVRI MALUKU WUJUDKAN PENGELOLA MATERI AUDIO VISUAL MODERN MELALUI PROGRAM SATU DATA MENUJU TRANSFORMASI DIGITAL DI TAHUN 2026</span>
                <span class="mx-6 text-amber-400 text-xs">✦</span>
                <span class="mx-6 font-bold tracking-widest text-xs">TVRI MALUKU SATU DATA TERINTEGRASI</span>
                <span class="mx-6 text-amber-400 text-xs">✦</span>
                <span class="mx-6 font-bold tracking-widest text-xs">AKSES ARSIP SIARAN & BERITA LEBIH MUDAH DAN CEPAT</span>
                <span class="mx-6 text-amber-400 text-xs">✦</span>
            </div>
        </div>

        <section class="relative pt-36 pb-20 overflow-hidden hero-pattern">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="fade-in">
                        <h2 id="main-title" class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">Pusat Data<br><span class="gradient-text">TVRI Maluku</span></h2>
                        <p id="hero-subtitle" class="text-xl text-gray-600 mb-8 leading-relaxed">Memotivasi dan Memberdayakan Melalui Konten Berkualitas</p>
                        <div class="flex gap-4 flex-wrap">
                            <button id="cta-transform" onclick="showPage('page-siaran')" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-xl">
                                Transformasi Digital
                            </button>
                            <button id="cta-video" class="px-8 py-4 bg-white border-2 border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition-all">
                                Lihat Video
                            </button>
                        </div>
                    </div>

                    <div class="relative fade-in">
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl h-[350px] md:h-[400px] w-full bg-gray-900 group border-4 border-white ring-1 ring-gray-200">
                            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100 slide-item">
                                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop" alt="Analisis Data" class="w-full h-full object-cover opacity-90 transform group-hover:scale-105 transition-transform duration-[10s]">
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-blue-900/90 via-blue-900/50 to-transparent p-8">
                                    <span class="bg-blue-600 text-white text-[10px] uppercase tracking-widest font-bold px-2 py-1 rounded mb-2 inline-block">Data Center</span>
                                    <h3 class="text-white font-bold text-2xl md:text-3xl leading-tight drop-shadow-md">Integrasi Big Data Penyiaran</h3>
                                </div>
                            </div>
                            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 slide-item">
                                <img src="https://images.unsplash.com/photo-1526628953301-3e589a6a8b74?q=80&w=2070&auto=format&fit=crop" alt="Studio" class="w-full h-full object-cover opacity-90 transform group-hover:scale-105 transition-transform duration-[10s]">
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-purple-900/90 via-purple-900/50 to-transparent p-8">
                                    <span class="bg-purple-600 text-white text-[10px] uppercase tracking-widest font-bold px-2 py-1 rounded mb-2 inline-block">Produksi</span>
                                    <h3 class="text-white font-bold text-2xl md:text-3xl leading-tight drop-shadow-md">Studio Berita Modern</h3>
                                </div>
                            </div>
                            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 slide-item">
                                <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2072&auto=format&fit=crop" alt="Konektivitas" class="w-full h-full object-cover opacity-90 transform group-hover:scale-105 transition-transform duration-[10s]">
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-amber-900/90 via-amber-900/50 to-transparent p-8">
                                    <span class="bg-amber-600 text-white text-[10px] uppercase tracking-widest font-bold px-2 py-1 rounded mb-2 inline-block">Jaringan</span>
                                    <h3 class="text-white font-bold text-2xl md:text-3xl leading-tight drop-shadow-md">Jangkauan Luas Terintegrasi</h3>
                                </div>
                            </div>
                            <div class="absolute bottom-6 right-6 flex gap-2 z-20">
                                <div class="h-1.5 rounded-full bg-white w-8 transition-all duration-300 dot-indicator cursor-pointer shadow-sm" onclick="manualSlide(0)"></div>
                                <div class="h-1.5 rounded-full bg-white/40 w-3 hover:bg-white/80 transition-all duration-300 dot-indicator cursor-pointer shadow-sm" onclick="manualSlide(1)"></div>
                                <div class="h-1.5 rounded-full bg-white/40 w-3 hover:bg-white/80 transition-all duration-300 dot-indicator cursor-pointer shadow-sm" onclick="manualSlide(2)"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-white" id="tentang">
            <div class="max-w-7xl mx-auto px-6">
                <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl overflow-hidden shadow-2xl relative">
                    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                    <div class="grid md:grid-cols-2 items-center p-12 relative z-10">
                        <div class="text-white space-y-6">
                            <div class="inline-block bg-blue-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Dashboard Utama</div>
                            <h2 class="text-4xl font-bold leading-tight">Portal Arsip TVRI Maluku</h2>
                            <p class="text-blue-100 text-lg">Akses dasbor lengkap untuk Berita, Program, Konten Media Baru, dan Promo dalam satu halaman terintegrasi.</p>
                            <button onclick="showPage('page-siaran')" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg hover:shadow-amber-500/30 transform hover:-translate-y-1">
                                <span>Buka Portal Arsip</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                     <div>
                        <h3 class="font-bold text-lg">TVRI Maluku</h3>
                        <p class="text-sm text-gray-400">Pengelola Materi Audio Visual</p>
                    </div>
                    <p class="text-gray-500 text-sm">© 2026 TVRI Maluku. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>

    <div id="page-siaran" class="page-section w-full min-h-full bg-gray-50 pb-12">
        <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-amber-600 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900">Portal Arsip TVRI Maluku</h1>
                </div>
                <button onclick="showPage('landing-page')" class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition-colors font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Kembali ke Utama
                </button>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto px-6 mt-12">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                 <div onclick="showPage('archive-berita')" class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-3xl p-8 card-hover cursor-pointer group relative overflow-hidden shadow-lg border border-blue-100">
                    <div class="w-20 h-20 bg-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-blue-300 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Berita</h3>
                    <p class="text-gray-600 mb-6">Arsip lengkap berita harian, liputan khusus, dan dialog aktual.</p>
                 </div>
                 
                 <div onclick="showPage('archive-program')" class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-3xl p-8 card-hover cursor-pointer group relative overflow-hidden shadow-lg border border-amber-100">
                    <div class="w-20 h-20 bg-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-amber-300 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Program</h3>
                    <p class="text-gray-600 mb-6">Koleksi program edukasi, budaya, dokumenter, dan hiburan.</p>
                 </div>

                  <div onclick="showPage('archive-kmb')" class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-3xl p-8 card-hover cursor-pointer group relative overflow-hidden shadow-lg border border-purple-100">
                    <div class="w-20 h-20 bg-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-purple-300 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Arsip KMB</h3>
                    <p class="text-gray-600 mb-6">Dashboard konten media baru: Podcast, Vlog, dan Sosmed.</p>
                 </div>
            </div>
        </div>
    </div>

    <div id="archive-berita" class="page-section w-full min-h-full bg-gray-50 pb-12">
        <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded flex items-center justify-center">B</span>
                    Arsip Berita
                </h1>
                <button onclick="showPage('page-siaran')" class="text-gray-600 hover:text-blue-600 font-medium">Kembali</button>
            </div>
        </nav>
        <div class="max-w-7xl mx-auto px-6 mt-8">
            <div class="bg-gradient-to-r from-blue-900 to-cyan-900 rounded-2xl shadow-xl p-8 text-white mb-8">
                <h2 class="text-3xl font-bold mb-2">Dashboard Metadata Berita</h2>
                <p class="text-blue-100">Pusat Data Redaksi</p>
                <div class="mt-6 flex gap-4">
                     <button onclick="openUploadModal()" class="bg-white text-blue-900 px-6 py-2 rounded-lg font-bold hover:bg-blue-50 transition">Upload Berita</button>
                     <button onclick="viewAllData('Berita')" class="border border-white text-white px-6 py-2 rounded-lg font-bold hover:bg-white/10 transition">Lihat Semua Data</button>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-8">
                <button onclick="selectCategory(this, 'Inspirasi Indonesia')" class="cat-btn px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-blue-50 transition shadow-sm">Inspirasi Indonesia</button>
                <button onclick="selectCategory(this, 'Maluku Hari Ini')" class="cat-btn px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-blue-50 transition shadow-sm">Maluku Hari Ini</button>
                <button onclick="selectCategory(this, 'Maluku Terkini')" class="cat-btn px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-blue-50 transition shadow-sm">Maluku Terkini</button>
                <button onclick="selectCategory(this, 'Bacarita Orang Maluku')" class="cat-btn px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-blue-50 transition shadow-sm">Bacarita</button>
            </div>

            <div id="data-details-view" class="hidden bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden fade-in">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h4 class="font-bold text-gray-800">Daftar Arsip: <span id="data-category-title" class="text-blue-600"></span></h4>
                    <button onclick="closeDetails()" class="text-gray-400 hover:text-red-500">Tutup</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3">No</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="data-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="archive-program" class="page-section w-full min-h-full bg-amber-50 pb-12">
         <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-8 h-8 bg-amber-100 text-amber-600 rounded flex items-center justify-center">P</span>
                    Arsip Program
                </h1>
                <button onclick="showPage('page-siaran')" class="text-gray-600 hover:text-amber-600 font-medium">Kembali</button>
            </div>
        </nav>
        <div class="max-w-7xl mx-auto px-6 mt-8">
            <div class="bg-gradient-to-r from-amber-800 to-orange-800 rounded-2xl shadow-xl p-8 text-white mb-8">
                <h2 class="text-3xl font-bold mb-2">Dashboard Metadata Program</h2>
                <div class="mt-6 flex gap-4">
                     <button onclick="openUploadModal('program')" class="bg-white text-amber-900 px-6 py-2 rounded-lg font-bold hover:bg-amber-50 transition">Upload Program</button>
                     <button onclick="viewProgramData('Semua Program')" class="border border-white text-white px-6 py-2 rounded-lg font-bold hover:bg-white/10 transition">Lihat Semua Data</button>
                </div>
            </div>

             <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3 mb-8">
                <button onclick="manageProgram('Pesona Indonesia')" class="px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium hover:bg-amber-50 transition shadow-sm text-left">Pesona Indonesia</button>
                <button onclick="manageProgram('Ayo Belajar Ceria')" class="px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium hover:bg-amber-50 transition shadow-sm text-left">Ayo Belajar Ceria</button>
                <button onclick="manageProgram('Dokumenter')" class="px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium hover:bg-amber-50 transition shadow-sm text-left">Dokumenter</button>
             </div>

             <div id="program-data-view" class="hidden bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden fade-in">
                <div class="px-6 py-4 border-b border-gray-200 bg-amber-50 flex justify-between items-center">
                    <h4 class="font-bold text-gray-800">Daftar: <span id="program-table-title" class="text-amber-600"></span></h4>
                    <button onclick="document.getElementById('program-data-view').classList.add('hidden')" class="text-gray-400 hover:text-red-500">Tutup</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3">No</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="program-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="archive-kmb" class="page-section w-full min-h-full bg-purple-50 pb-12">
         <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded flex items-center justify-center">K</span>
                    Arsip KMB
                </h1>
                <button onclick="showPage('page-siaran')" class="text-gray-600 hover:text-purple-600 font-medium">Kembali</button>
            </div>
        </nav>
        <div class="max-w-7xl mx-auto px-6 mt-8">
            <div class="bg-gradient-to-r from-purple-800 to-indigo-800 rounded-2xl shadow-xl p-8 text-white mb-8">
                <h2 class="text-3xl font-bold mb-2">Dashboard Media Baru</h2>
                 <div class="mt-6 flex gap-4">
                     <button onclick="openUploadModal('kmb')" class="bg-white text-purple-900 px-6 py-2 rounded-lg font-bold hover:bg-purple-50 transition">Upload Konten</button>
                     <button onclick="viewKMBData('Semua Konten')" class="border border-white text-white px-6 py-2 rounded-lg font-bold hover:bg-white/10 transition">Lihat Semua Data</button>
                </div>
            </div>
             <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
                <button onclick="manageKMB('Podcast')" class="px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium hover:bg-purple-50 transition shadow-sm text-left">Podcast</button>
                <button onclick="manageKMB('Vlog')" class="px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium hover:bg-purple-50 transition shadow-sm text-left">Vlog</button>
                <button onclick="manageKMB('Media Sosial')" class="px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium hover:bg-purple-50 transition shadow-sm text-left">Media Sosial</button>
             </div>
             
             <div id="kmb-data-view" class="hidden bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden fade-in">
                <div class="px-6 py-4 border-b border-gray-200 bg-purple-50 flex justify-between items-center">
                    <h4 class="font-bold text-gray-800">Daftar: <span id="kmb-table-title" class="text-purple-600"></span></h4>
                    <button onclick="document.getElementById('kmb-data-view').classList.add('hidden')" class="text-gray-400 hover:text-red-500">Tutup</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3">No</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="kmb-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="uploadModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-[100]">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-xl shadow-2xl z-50 overflow-y-auto">
            <div class="modal-content py-4 text-left px-6">
                <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                    <p class="text-xl font-bold text-gray-800">Upload Data Baru</p>
                    <div class="cursor-pointer z-50 hover:text-red-500" onclick="closeUploadModal()">
                        <svg class="fill-current text-black" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
                            <path d="M14.53 4.53l-1.06-1.06L9 7.94 4.53 3.47 3.47 4.53 7.94 9l-4.47 4.47 1.06 1.06L9 10.06l4.47 4.47 1.06-1.06L10.06 9z"></path>
                        </svg>
                    </div>
                </div>
                <div class="my-5 space-y-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal</label>
                        <input type="date" id="input-date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Judul</label>
                        <input type="text" id="input-title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                         <label class="block text-gray-700 text-sm font-bold mb-2">Link Data</label>
                         <input type="url" id="input-link" placeholder="https://..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                        <select id="input-status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                            <option value="Selesai">Selesai</option>
                            <option value="Revisi">Revisi</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end pt-2">
                    <button onclick="closeUploadModal()" class="px-4 py-2 bg-transparent p-3 rounded-lg text-blue-500 hover:bg-gray-100 mr-2">Batal</button>
                    <button onclick="saveNewData()" class="px-4 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700 font-bold">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <div id="confirmModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-[110]">
        <div class="absolute w-full h-full bg-gray-900 opacity-50"></div>
        <div class="bg-white w-11/12 md:max-w-sm mx-auto rounded-xl shadow-2xl z-50 p-6 text-center transform scale-95 transition-transform duration-200" id="confirmContent">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-500 mb-6" id="confirmMessage">Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="flex justify-center gap-3">
                <button id="btnCancelConfirm" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button id="btnYesConfirm" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <div id="toast-container"></div>

    <script>
        // Global Data Storage & Config
        window.archiveData = [];
        let currentContext = null; 
        let activeConfirmCallback = null;

        // --- FETCH UTILITIES FOR LARAVEL ---
        // Helper untuk mengambil token CSRF dari meta tag
        const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // Fungsi Ambil Data dari Database (READ)
        async function fetchAllData() {
            try {
                // Sesuaikan endpoint ini dengan route GET Anda di Laravel
                const response = await fetch('/api/archives'); 
                if (response.ok) {
                    window.archiveData = await response.json();
                    // Tidak perlu refresh manual, tabel akan dirender saat user klik kategori
                }
            } catch (error) {
                console.error("Gagal mengambil data:", error);
            }
        }

        // --- UI UTILITIES ---
        
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast';
            
            const icon = type === 'success' 
                ? `<svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`
                : `<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>`;

            toast.innerHTML = `${icon}<span class="font-medium text-gray-700 text-sm">${message}</span>`;
            container.appendChild(toast);
            
            requestAnimationFrame(() => toast.classList.add('show'));
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function showConfirmModal(message, callback) {
            const modal = document.getElementById('confirmModal');
            document.getElementById('confirmMessage').textContent = message;
            activeConfirmCallback = callback;
            modal.classList.remove('opacity-0', 'pointer-events-none');
            document.getElementById('confirmContent').classList.replace('scale-95', 'scale-100');
        }

        function closeConfirmModal() {
            const modal = document.getElementById('confirmModal');
            modal.classList.add('opacity-0', 'pointer-events-none');
            document.getElementById('confirmContent').classList.replace('scale-100', 'scale-95');
            activeConfirmCallback = null;
        }

        document.getElementById('btnCancelConfirm').addEventListener('click', closeConfirmModal);
        document.getElementById('btnYesConfirm').addEventListener('click', () => {
            if (activeConfirmCallback) activeConfirmCallback();
            closeConfirmModal();
        });

        // --- NAVIGATION ---
        
        window.showPage = function(pageId) {
            document.querySelectorAll('.page-section').forEach(page => page.classList.remove('active'));
            const target = document.getElementById(pageId);
            if (target) {
                target.classList.add('active');
                window.scrollTo(0, 0);
            }
        };

        // --- LOGIC CATEGORIES ---
        
        window.selectCategory = function(btn, categoryName) {
            document.querySelectorAll('.cat-btn').forEach(b => b.classList.replace('bg-blue-600', 'bg-white'));
            btn.classList.replace('bg-white', 'bg-blue-600');
            btn.classList.add('text-white');
            viewAllData(categoryName);
        };

        window.viewAllData = function(category) {
            currentContext = category;
            const tableBody = document.getElementById('data-table-body');
            document.getElementById('data-category-title').textContent = category;
            document.getElementById('data-details-view').classList.remove('hidden');
            renderTable(tableBody, category);
        };

        window.manageProgram = function(programName) {
            currentContext = programName;
            viewProgramData(programName);
        };

        window.viewProgramData = function(title) {
            currentContext = title;
            const tableBody = document.getElementById('program-table-body');
            document.getElementById('program-table-title').textContent = title;
            document.getElementById('program-data-view').classList.remove('hidden');
            renderTable(tableBody, title);
        }

        window.manageKMB = function(kmbName) {
            currentContext = kmbName;
            viewKMBData(kmbName);
        };

        window.viewKMBData = function(title) {
            currentContext = title;
            const tableBody = document.getElementById('kmb-table-body');
            document.getElementById('kmb-table-title').textContent = title;
            document.getElementById('kmb-data-view').classList.remove('hidden');
            renderTable(tableBody, title);
        }

        window.closeDetails = function() {
            document.getElementById('data-details-view').classList.add('hidden');
        };

        // --- RENDER TABLE ---

        function renderTable(tbodyElement, filterCategory) {
            let data = window.archiveData;
            if (filterCategory && !filterCategory.includes('Semua')) {
                data = window.archiveData.filter(item => item.category === filterCategory);
            }

            if (data.length === 0) {
                tbodyElement.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-gray-400 bg-gray-50 italic">Belum ada data di database.</td></tr>`;
                return;
            }

            tbodyElement.innerHTML = data.map((item, index) => `
                <tr class="bg-white hover:bg-gray-50 border-b last:border-0">
                    <td class="px-6 py-4 font-medium text-gray-900">${index + 1}</td>
                    <td class="px-6 py-4 text-gray-500">${item.date}</td>
                    <td class="px-6 py-4 font-bold text-gray-800">
                        ${item.title}
                        <div class="text-xs text-gray-400 font-normal">${item.category}</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 rounded-full text-xs font-bold ${item.status === 'Selesai' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                            ${item.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                             <a href="${item.link}" target="_blank" class="text-blue-600 hover:bg-blue-50 p-1 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg></a>
                             <button onclick="deleteArchive('${item.id}')" class="text-red-600 hover:bg-red-50 p-1 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                        </div>
                    </td>
                </tr>`).join('');
        }

        // --- DATABASE OPERATIONS (CREATE & DELETE) ---

        window.saveNewData = async function() {
            const date = document.getElementById('input-date').value;
            const title = document.getElementById('input-title').value;
            const link = document.getElementById('input-link').value || '#';
            const status = document.getElementById('input-status').value;
            let category = currentContext || "Umum";

            if (!date || !title) {
                showToast("Mohon lengkapi Tanggal dan Judul", "error");
                return;
            }

            try {
                const response = await fetch('/api/archives', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ date, title, link, status, category })
                });

                if (response.ok) {
                    showToast("Data berhasil disimpan ke database");
                    closeUploadModal();
                    await fetchAllData(); // Ambil data terbaru
                    // Refresh view tabel yang sedang dibuka
                    if (currentContext) renderCurrentView();
                } else {
                    showToast("Gagal simpan ke database", "error");
                }
            } catch (error) {
                showToast("Error Koneksi Database", "error");
            }
        };

        window.deleteArchive = function(id) {
            showConfirmModal(`Hapus data ini secara permanen dari database?`, async () => {
                try {
                    const response = await fetch(`/api/archives/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': getCsrfToken() }
                    });

                    if (response.ok) {
                        showToast("Data dihapus");
                        await fetchAllData();
                        renderCurrentView();
                    }
                } catch (error) {
                    showToast("Gagal hapus data", "error");
                }
            });
        };

        function renderCurrentView() {
            if (document.getElementById('archive-berita').classList.contains('active')) viewAllData(currentContext);
            else if (document.getElementById('archive-program').classList.contains('active')) viewProgramData(currentContext);
            else if (document.getElementById('archive-kmb').classList.contains('active')) viewKMBData(currentContext);
        }

        // --- MODAL CONTROL ---

        window.openUploadModal = (ctx) => {
            document.getElementById('uploadModal').classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('modal-active');
        };

        window.closeUploadModal = () => {
            document.getElementById('uploadModal').classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('modal-active');
        };

        // --- SLIDER & INIT ---
        let slideIndex = 0;
        function showSlides() {
            const slides = document.querySelectorAll('.slide-item');
            const dots = document.querySelectorAll('.dot-indicator');
            if (slides.length === 0) return;
            slides.forEach(s => s.classList.replace('opacity-100', 'opacity-0'));
            dots.forEach(d => d.classList.replace('w-8', 'w-3'));
            slideIndex = (slideIndex + 1) > slides.length ? 1 : slideIndex + 1;
            slides[slideIndex - 1].classList.replace('opacity-0', 'opacity-100');
            dots[slideIndex - 1].classList.replace('w-3', 'w-8');
            setTimeout(showSlides, 5000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            showSlides();
            fetchAllData(); // Load data saat halaman pertama dibuka
        });
    </script>
</body>
</html>