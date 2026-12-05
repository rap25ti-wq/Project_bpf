<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([
            $field => $data['login'],
            'password' => $data['password'],
            'role' => 'admin',
            'is_active' => true,
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Email/username atau password salah.'])->onlyInput('login');
    }

    public function showRegister()
    {
        return view('auth.admin-register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|alpha_dash|max:50|unique:users,username',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create($data + ['role' => 'admin', 'is_active' => true]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Registrasi berhasil. Selamat datang, '.$user->name.'!');
    }

    public function showPelaksanaLogin()
    {
        return view('auth.pelaksana-login');
    }

    public function pelaksanaLogin(Request $request)
    {
        $data = $request->validate([
            'id_pelaksana' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt([
            'id_pelaksana' => strtoupper(trim($data['id_pelaksana'])),
            'password' => $data['password'],
            'role' => 'pelaksana',
            'is_active' => true,
        ])) {
            $request->session()->regenerate();

            return redirect()->route('pelaksana.dashboard');
        }

        return back()->withErrors(['id_pelaksana' => 'ID Pelaksana atau password salah, atau akun dinonaktifkan.'])
            ->onlyInput('id_pelaksana');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}