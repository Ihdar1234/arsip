<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TVRI Arsip')</title>
    
    <!-- Tailwind CSS 4 CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        tvri: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        }
                    }
                }
            }
        }
    </script>
    
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply bg-gray-50 text-gray-900 antialiased;
            }
        }
        
        @layer components {
            .sidebar-link {
                @apply flex items-center gap-3 px-4 py-3 text-sm font-medium text-gray-300 rounded-lg transition-all duration-200 hover:bg-tvri-800 hover:text-white;
            }
            .sidebar-link.active {
                @apply bg-tvri-800 text-white border-r-2 border-white;
            }
            .card {
                @apply bg-white rounded-xl shadow-sm border border-gray-100 p-6;
            }
            .btn {
                @apply inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed;
            }
            .btn-primary {
                @apply bg-tvri-600 text-white hover:bg-tvri-700 focus:ring-tvri-500 shadow-sm hover:shadow;
            }
            .btn-success {
                @apply bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-500 shadow-sm hover:shadow;
            }
            .btn-danger {
                @apply bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 shadow-sm hover:shadow;
            }
            .btn-warning {
                @apply bg-amber-500 text-white hover:bg-amber-600 focus:ring-amber-500 shadow-sm hover:shadow;
            }
            .btn-secondary {
                @apply bg-gray-100 text-gray-700 hover:bg-gray-200 focus:ring-gray-500 border border-gray-200;
            }
            .form-input {
                @apply w-full px-4 py-2.5 bg-white border border-gray-200 rounded-lg text-sm text-gray-900 placeholder-gray-400 transition-all duration-200 focus:border-tvri-500 focus:ring-2 focus:ring-tvri-200 outline-none;
            }
            .form-label {
                @apply block text-sm font-medium text-gray-700 mb-1.5;
            }
            .data-table {
                @apply w-full text-left border-collapse;
            }
            .data-table th {
                @apply px-4 py-3.5 bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200;
            }
            .data-table td {
                @apply px-4 py-4 border-b border-gray-100 text-sm text-gray-700;
            }
            .data-table tbody tr:hover {
                @apply bg-gray-50/80;
            }
            .badge {
                @apply inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium;
            }
        }
        
        @layer utilities {
            .scrollbar-thin {
                scrollbar-width: thin;
                scrollbar-color: #cbd5e1 transparent;
            }
            .scrollbar-thin::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            .scrollbar-thin::-webkit-scrollbar-track {
                background: transparent;
            }
            .scrollbar-thin::-webkit-scrollbar-thumb {
                background-color: #cbd5e1;
                border-radius: 3px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body class="min-h-screen">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('layouts.sidebar')
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Header -->
            @include('layouts.header')
            
            <!-- Content -->
            <main class="flex-1 overflow-y-auto scrollbar-thin bg-gray-50 p-4 sm:p-6 lg:p-8">
                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="mb-6 flex items-center gap-3 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 animate-fade-in">
                        <i class="fas fa-check-circle text-emerald-500"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 flex items-center gap-3 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-red-700">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif
                
                @yield('content')
            </main>
            
            <!-- Footer -->
            @include('layouts.footer')
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('-translate-x-full');
        });
        
        // Auto hide alerts
        setTimeout(function() {
            document.querySelectorAll('[class*="bg-emerald-50"], [class*="bg-red-50"]').forEach(function(el) {
                el.style.transition = 'all 0.5s ease';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-10px)';
                setTimeout(function() {
                    el.remove();
                }, 500);
            });
        }, 5000);
    </script>
    
    @stack('scripts')
</body>
</html>
