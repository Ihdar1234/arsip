@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 pb-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="space-y-6">
            <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm text-center relative overflow-hidden group">
                <div class="absolute -top-12 -right-12 w-32 h-32 bg-tvri-50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="relative inline-block mb-4">
                        <img id="previewFoto" src="{{ auth()->user()->foto ? asset('storage/' . auth()->user()->foto) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->nama) . '&background=003366&color=fff&size=128' }}" 
                             class="w-24 h-24 rounded-3xl object-cover shadow-xl border-4 border-white mx-auto" alt="Avatar">
                        <div class="absolute -bottom-2 -right-2 h-8 w-8 bg-emerald-500 border-4 border-white rounded-full flex items-center justify-center shadow-sm">
                            <i class="fas fa-check text-[10px] text-white"></i>
                        </div>
                    </div>
                    <h2 class="text-xl font-black text-slate-800 tracking-tight">{{ auth()->user()->nama }}</h2>
                    <p class="text-xs font-bold text-tvri-600 uppercase tracking-widest mt-1">{{ auth()->user()->username }}</p>
                </div>
            </div>

            <div class="bg-slate-900 rounded-3xl p-6 text-white shadow-xl">
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Keamanan Akun</h3>
                <p class="text-xs text-slate-300 leading-relaxed">Pastikan password Anda terdiri dari minimal 8 karakter dengan kombinasi huruf dan angka untuk perlindungan maksimal.</p>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3">
                    <i class="fas fa-check-circle"></i>
                    <p class="text-sm font-bold">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-100 text-rose-700 px-6 py-4 rounded-2xl">
                    <ul class="text-xs font-bold list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/30">
                    <h3 class="font-black text-slate-800 uppercase tracking-widest text-xs">Update Informasi Personal</h3>
                </div>
                
                <form id="formProfil" action="{{ route('profile') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ old('nama', auth()->user()->nama) }}" class="form-input" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-input" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon', auth()->user()->telepon) }}" class="form-input">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Foto Profil (Maks 1MB)</label>
                            <input type="file" name="foto" id="inputFoto" class="form-input" accept="image/png, image/jpeg, image/jpg">
                            <p id="errorFoto" class="text-rose-500 text-[10px] font-bold mt-1 hidden italic"></p>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" id="btnSubmit" class="btn btn-primary px-10 shadow-lg shadow-tvri-200 transition-all">
                            Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/30 flex items-center justify-between">
                    <h3 class="font-black text-slate-800 uppercase tracking-widest text-xs">Ganti Password</h3>
                    <i class="fas fa-shield-alt text-slate-300"></i>
                </div>
                
                <form action="{{ route('profile.password') }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    <div class="space-y-5">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password Saat Ini</label>
                            <div class="relative">
                                <input type="password" name="current_password" class="form-input pl-10" required>
                                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password Baru</label>
                                <div class="relative">
                                    <input type="password" name="password" class="form-input pl-10" required placeholder="Min. 8 karakter">
                                    <i class="fas fa-key absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Konfirmasi Password</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" class="form-input pl-10" required>
                                    <i class="fas fa-redo-alt absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="btn !bg-slate-900 !text-white hover:!bg-black px-10 shadow-xl transition-all">
                            Perbarui Keamanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Logika Preview dan Validasi Ukuran Foto
    document.getElementById('inputFoto').addEventListener('change', function() {
        const file = this.files[0];
        const errorElement = document.getElementById('errorFoto');
        const btnSubmit = document.getElementById('btnSubmit');
        const preview = document.getElementById('previewFoto');

        if (file) {
            // Validasi ukuran file (1MB = 1048576 bytes)
            if (file.size > 1048576) {
                errorElement.innerText = "× Ukuran file terlalu besar! Maksimal 2MB.";
                errorElement.classList.remove('hidden');
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                this.value = ""; // Reset input
            } else {
                errorElement.classList.add('hidden');
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                
                // Live Preview
                const reader = new FileReader();
                reader.onload = (e) => preview.src = e.target.result;
                reader.readAsDataURL(file);
            }
        }
    });
</script>
@endpush