<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)
                    ->orWhere('email', $request->username)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'username' => ['Username atau password salah.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'username' => ['Akun Anda telah dinonaktifkan.'],
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        
        Log::catat('login', 'users', $user->id);

        return redirect()->intended('dashboard');
    }

    public function logout(Request $request)
    {
        Log::catat('logout', 'users', auth()->id());
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showProfile()
    {
        return view('auth.profile');
    }

 public function updateProfile(Request $request)
{
    $user = auth()->user();

    // Validasi: foto maksimal 1024 KB (1MB)
    $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'telepon' => 'nullable|string|max:20',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:1024', 
    ], [
        'foto.max' => 'Ukuran foto terlalu besar! Maksimal adalah 1MB.',
        'foto.image' => 'File harus berupa gambar (JPG, PNG).',
    ]);

    $data = $request->only(['nama', 'email', 'telepon']);

    if ($request->hasFile('foto')) {
        // 1. Hapus foto lama dari storage jika ada
        if ($user->foto && \Storage::disk('public')->exists($user->foto)) {
            \Storage::disk('public')->delete($user->foto);
        }

        // 2. Simpan file baru ke folder 'profiles' di disk 'public'
        $path = $request->file('foto')->store('profiles', 'public');
        
        // 3. Masukkan path ke database
        $data['foto'] = $path; 
    }

    // Update data ke database (Pastikan 'foto' sudah di-fillable di Model User)
    $user->update($data);

    // Catat ke log aktivitas
    Log::catat('update', 'users', $user->id, null, $data);

    return redirect()->back()->with('success', 'Profil dan foto berhasil diperbarui.');
}

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        Log::catat('update_password', 'users', $user->id);

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }
}
