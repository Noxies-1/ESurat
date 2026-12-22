<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['username' => 'required|string', 'password' => 'required|string']);

        $username = \App\Models\User::whereHas('penduduk', fn ($q) => $q->where('nik', $data['username']))
            ->value('username') ?? $data['username'];

        if (! Auth::attempt(['username' => $username, 'password' => $data['password'], 'aktif' => true])) {
            return back()->withErrors(['username' => 'Username atau password salah, atau akun nonaktif.'])->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function gantiPassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => 'required|current_password',
            'password' => ['required', 'confirmed', 'different:password_lama', Password::min(8)->letters()->numbers()],
        ]);

        $request->user()->update(['password' => $data['password'], 'wajib_ganti_password' => false]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
