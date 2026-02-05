<header class="bg-white border-b border-gray-100 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-40">
    <div class="flex items-center gap-4">
        <button id="sidebarToggle" class="lg:hidden p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
            <i class="fas fa-bars text-lg"></i>
        </button>
        
        <div>
            <h2 class="text-xl font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h2>
        </div>
    </div>
    
    <div class="flex items-center gap-4">
        <!-- Search -->
        <div class="hidden md:block">
            <form action="{{ request()->url() }}" method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Cari data..." 
                    class="w-64 pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-tvri-500 focus:ring-2 focus:ring-tvri-200 outline-none transition-all">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </form>
        </div>
        
        <!-- Notifications -->
        <button class="relative p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
            <i class="fas fa-bell text-lg"></i>
            <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">3</span>
        </button>
        
        <!-- User Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-3 p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-tvri-500 to-tvri-600 text-white flex items-center justify-center text-sm font-semibold">
                    {{ substr(auth()->user()->nama, 0, 1) }}
                </div>
                <span class="hidden sm:block text-sm font-medium text-gray-700">{{ auth()->user()->nama }}</span>
                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
            </button>
            
            <div x-show="open" @click.away="open = false" 
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50"
                style="display: none;">
                <div class="px-4 py-3 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->nama }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                </div>
                <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-user text-gray-400 w-4"></i> Profil
                </a>
                <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-cog text-gray-400 w-4"></i> Pengaturan
                </a>
                <div class="border-t border-gray-100 mt-1 pt-1">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                            <i class="fas fa-sign-out-alt w-4"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Alpine.js -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
