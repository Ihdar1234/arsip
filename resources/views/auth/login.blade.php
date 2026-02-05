<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TVRI Digital Archive</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        tvri: {
                            50: '#f0f4ff',
                            100: '#e0e9fe',
                            200: '#c1d3fe',
                            300: '#91b1fd',
                            400: '#5a89f9',
                            500: '#345ff3', // Brand Color Utama
                            600: '#2343e8',
                            700: '#1a33cc',
                            800: '#1b2ba5',
                            900: '#1b2a83',
                            950: '#10174f',
                        }
                    }
                }
            }
        }
    </script>
    
    <style type="text/tailwindcss">
        @layer base {
            body { @apply antialiased text-slate-900; }
        }
        .glass-panel {
            @apply bg-white/90 backdrop-blur-xl border border-white/20 shadow-[0_20px_50px_rgba(0,0,0,0.1)];
        }
        .input-field {
            @apply w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl transition-all duration-300
                   focus:bg-white focus:border-tvri-500 focus:ring-4 focus:ring-tvri-500/10 focus:outline-none;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-6 bg-[#0a0f1d] relative overflow-hidden">
    
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-tvri-600/20 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[30%] h-[30%] bg-blue-600/10 rounded-full blur-[100px]"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-tr from-tvri-600 to-tvri-400 rounded-3xl shadow-2xl shadow-tvri-500/30 mb-6 rotate-3">
                <i class="fas fa-tv text-4xl text-white -rotate-3"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-white tracking-tight uppercase italic">TVRI <span class="text-tvri-400 font-light not-italic">Archive</span></h1>
            <div class="flex items-center justify-center gap-2 mt-3">
                <span class="h-px w-8 bg-tvri-500/50"></span>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.2em]">Digital Management System</p>
                <span class="h-px w-8 bg-tvri-500/50"></span>
            </div>
        </div>
        
        <div class="glass-panel rounded-[2rem] p-10 overflow-hidden relative">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-transparent via-tvri-500 to-transparent opacity-50"></div>
            
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-800">Sign In</h2>
                <p class="text-slate-500 text-sm mt-1">Masukkan kredensial Anda untuk akses sistem.</p>
            </div>
            
            @if($errors->any())
                <div class="mb-6 flex items-start gap-3 p-4 bg-rose-50 border border-rose-100 rounded-2xl text-rose-700 animate-[shake_0.5s_ease-in-out]">
                    <i class="fas fa-circle-exclamation mt-1"></i>
                    <ul class="text-sm font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Identity</label>
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-tvri-500 transition-colors">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input type="text" name="username" value="{{ old('username') }}" 
                            class="input-field"
                            placeholder="Username atau Email" required autofocus>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Password</label>
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-tvri-500 transition-colors">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>
                        <input type="password" name="password" id="password"
                            class="input-field"
                            placeholder="••••••••" required>
                        <button type="button" onclick="togglePassword()" 
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="fa-regular fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center justify-between px-1">
                    <label class="flex items-center gap-2.5 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-slate-200 text-tvri-600 focus:ring-tvri-500/20 transition-all">
                        <span class="text-sm text-slate-500 group-hover:text-slate-700">Ingat Sesi</span>
                    </label>
                    <a href="#" class="text-sm font-bold text-tvri-600 hover:text-tvri-800 underline-offset-4 hover:underline">Recovery?</a>
                </div>
                
                <button type="submit" 
                    class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold hover:bg-tvri-600 active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-3 shadow-xl shadow-slate-900/10">
                    Masuk ke Dashboard
                    <i class="fas fa-chevron-right text-xs opacity-50"></i>
                </button>
            </form>
            
            <div class="mt-10 pt-6 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-500">
                    Bantuan teknis? 
                    <a href="#" class="font-bold text-slate-900 hover:text-tvri-600 border-b-2 border-tvri-500/20">Hubungi Administrator</a>
                </p>
            </div>
        </div>
        
        <div class="mt-12 text-center space-y-4">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-[0.3em]">
                &copy; {{ date('Y') }} Televisi Republik Indonesia
            </p>
            <div class="flex justify-center gap-6">
                <a href="#" class="text-slate-600 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-slate-600 hover:text-white transition-colors"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-slate-600 hover:text-white transition-colors"><i class="fab fa-facebook"></i></a>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.className = 'fa-regular fa-eye-slash';
            } else {
                password.type = 'password';
                icon.className = 'fa-regular fa-eye';
            }
        }
    </script>
</body>
</html>