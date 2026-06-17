<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function login()
    {
        if (auth()->check()) {

            if (auth()->user()->role == 1) {
                return redirect('/admin_guru/dashboard');
            }

            return redirect('/siswa/dashboard');
        }

        return view('auth_login.login');
    }

    public function register()
    {
        return view('auth_login.register');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'nomor_induk' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('nomor_induk', $request->nomor_induk)->first();

        if (!$user) {
            return back()->with('error', 'NIS / NIP tidak ditemukan');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        Auth::login($user);

        if ($user->role == 1) {
            return redirect()->route('guru.dashboard');
        }

        return redirect()->route('siswa.dashboard');
    }

    public function prosesRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nomor_induk' => 'required|unique:users,nomor_induk',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'nomor_induk' => $request->nomor_induk,
            'password' => Hash::make($request->password),
            'foto' => null,
            'role' => 0,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }
}