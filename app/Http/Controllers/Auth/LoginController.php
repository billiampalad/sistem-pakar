<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan form login administrator.
     */
    public function create()
    {
        return view('auth.login');
    }
    /**
     * Memproses login: email & password benar DAN memiliki role admin.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        // 1. Cek email & password
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        // 2. Cek role admin (Spatie). Jika bukan admin, keluarkan lagi.
        if (! $request->user()->hasRole('admin')) {
            Auth::logout();
            return back()->withErrors(['email' => 'Akun Anda tidak memiliki akses
administrator.'])->onlyInput('email');
        }
        // 3. Buat ulang session id (mencegah session fixation), lalu ke dashboard
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }
    /**
     * Logout administrator.
     */
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }
}
