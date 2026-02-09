<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    /* =========================
       SIGN IN = DAFTAR TAMU
    ========================= */
    public function showSigninForm()
    {
        return view('auth.signin');
    }

    public function signin(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'tamu',
        ]);

        // login otomatis setelah daftar
        Auth::attempt([
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        return redirect()->route('dashboard.tamu')
            ->with('success', 'Akun tamu berhasil dibuat');
    }

    /* =========================
       LOGIN = MASUK AKUN
    ========================= */


      public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1️⃣ Validasi
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 2️⃣ Coba login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3️⃣ Ambil user login
            $user = auth()->user();

            // 4️⃣ Redirect berdasarkan role
            if ($user->role === 'tamu') {
                return redirect()->route('dashboard');
            }

            if ($user->role === 'staf') {
                return redirect()->route('dashboard.staf');
            }

            if ($user->role === 'admin') {
                return redirect()->route('dashboard'); // dashboard admin
            }

            // 5️⃣ Role tidak dikenal
            Auth::logout();
            return back()->withErrors([
                'email' => 'Role tidak valid'
            ]);
        }

        // 6️⃣ Gagal login
        return back()->withErrors([
            'email' => 'Email atau password salah'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
