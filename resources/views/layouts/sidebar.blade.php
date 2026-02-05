<aside class="sidebar fixed inset-y-0 left-0 z-50 w-72 bg-tvri-900 text-white transition-all duration-300 lg:translate-x-0 -translate-x-full lg:static lg:inset-0 flex flex-col">
    <!-- Logo -->
    <div class="flex items-center gap-4 h-16 px-6 bg-tvri-950 border-b border-tvri-800">
        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
            <i class="fas fa-tv text-xl"></i>
        </div>
        <div>
            <h1 class="text-lg font-bold tracking-tight">TVRI ARSIP</h1>
            <p class="text-xs text-tvri-300">Sistem Manajemen Arsip</p>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto scrollbar-thin py-4 px-3">
        <!-- Main Menu -->
        <div class="mb-6">
            <p class="px-4 text-xs font-semibold text-tvri-400 uppercase tracking-wider mb-2">Menu Utama</p>
            
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie w-5 text-center"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <!-- Arsip Menu -->
        <div class="mb-6">
            <p class="px-4 text-xs font-semibold text-tvri-400 uppercase tracking-wider mb-2">Arsip</p>
            
            <a href="{{ route('programs.index') }}" class="sidebar-link {{ request()->routeIs('programs.*') ? 'active' : '' }}">
                <i class="fas fa-video w-5 text-center"></i>
                <span>Program</span>
                <span class="ml-auto text-xs bg-tvri-800 px-2 py-0.5 rounded-full">{{ \App\Models\Program::count() }}</span>
            </a>
            
            <a href="{{ route('berita.index') }}" class="sidebar-link {{ request()->routeIs('berita.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper w-5 text-center"></i>
                <span>Berita</span>
                <span class="ml-auto text-xs bg-tvri-800 px-2 py-0.5 rounded-full">{{ \App\Models\Berita::count() }}</span>
            </a>
            
            <a href="{{ route('videos.index') }}" class="sidebar-link {{ request()->routeIs('videos.*') ? 'active' : '' }}">
                <i class="fas fa-film w-5 text-center"></i>
                <span>Video</span>
            </a>
            
            <a href="{{ route('dokumen.index') }}" class="sidebar-link {{ request()->routeIs('dokumen.*') ? 'active' : '' }}">
                <i class="fas fa-file-lines w-5 text-center"></i>
                <span>Dokumen</span>
            </a>
        </div>
        
        <!-- Laporan Menu -->
        <div class="mb-6">
            <p class="px-4 text-xs font-semibold text-tvri-400 uppercase tracking-wider mb-2">Laporan</p>
            
            <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar w-5 text-center"></i>
                <span>Laporan & Statistik</span>
            </a>
        </div>
        
        <!-- Admin Menu -->
        @role('Admin')
        <div class="mb-6">
            <p class="px-4 text-xs font-semibold text-tvri-400 uppercase tracking-wider mb-2">Administrasi</p>
            
            <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users w-5 text-center"></i>
                <span>Manajemen User</span>
            </a>
        </div>
        @endrole
    </nav>
    
    <!-- User Info -->
    <div class="p-4 bg-tvri-950 border-t border-tvri-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-tvri-500 to-tvri-600 flex items-center justify-center text-sm font-semibold">
                {{ substr(auth()->user()->nama, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate">{{ auth()->user()->nama }}</p>
                <p class="text-xs text-tvri-400">{{ auth()->user()->roles->first()->name ?? 'User' }}</p>
            </div>
        </div>
    </div>
</aside>
