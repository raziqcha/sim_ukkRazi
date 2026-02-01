<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        
        return view('login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:admin,siswa',
        ], [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
        ]);

        $username = $request->username;
        $password = $request->password;
        $role = $request->role;

        // Cek berdasarkan role
        if ($role === 'admin') {
            // Login sebagai admin dari tabel users
            $user = User::where('username', $username)->first();

            if ($user && Hash::check($password, $user->password)) {
                // Login berhasil
                Auth::login($user, $request->filled('remember'));
                
                $request->session()->regenerate();
                
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang, ' . $user->username);
            }
        } elseif ($role === 'siswa') {
            // Login sebagai siswa dari tabel siswa
            $siswa = Siswa::where('NISN', $username)->first();

            if ($siswa && Hash::check($password, $siswa->password)) {
                // Buat session manual untuk siswa
                $request->session()->put('siswa_id', $siswa->id_siswa);
                $request->session()->put('siswa_nisn', $siswa->NISN);
                $request->session()->put('siswa_nama', $siswa->Nama);
                $request->session()->put('siswa_kelas', $siswa->Kelas);
                $request->session()->put('role', 'siswa');
                
                $request->session()->regenerate();
                
                return redirect()->route('siswa.dashboard')
                    ->with('success', 'Selamat datang, ' . $siswa->Nama);
            }
        }

        // Login gagal
        return back()->withInput($request->only('username', 'role'))
            ->with('error', 'Username, password, atau role tidak sesuai');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
        }
        
        // Hapus semua session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah logout');
    }

    /**
     * Redirect ke dashboard sesuai role
     */
    private function redirectToDashboard()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        } elseif (session('role') === 'siswa') {
            return redirect()->route('siswa.dashboard');
        }
        
        return redirect()->route('login');
    }
}
