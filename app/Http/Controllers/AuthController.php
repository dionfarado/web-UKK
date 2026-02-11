<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            ActivityLog::log('login', 'User ' . Auth::user()->name . ' berhasil login');
            
            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        ActivityLog::log('logout', 'User ' . Auth::user()->name . ' logout');
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'kelas' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username, // Enters as NISN
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pengguna',
            'phone' => $request->phone,
            'nip_nis' => $request->username, // Also save as NISN
            'kelas' => $request->kelas,
        ]);

        ActivityLog::log('register', 'User baru ' . $user->name . ' berhasil mendaftar');

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang, ' . $user->name);
    }

    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'email' => 'required|email|string',
        ]);

        $user = User::where('username', $request->username)
                    ->where('email', $request->email)
                    ->first();

        if (!$user) {
            return back()->withErrors(['username' => 'Data tidak cocok dengan rekaman kami.'])->onlyInput('username');
        }

        // Simpan user_id di session untuk proses reset (Versi Simple)
        session(['reset_user_id' => $user->id]);

        return redirect()->route('password.reset');
    }

    public function showResetPassword()
    {
        if (!session('reset_user_id')) {
            return redirect()->route('password.request')->withErrors(['username' => 'Silakan lakukan verifikasi data terlebih dahulu.']);
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $userId = session('reset_user_id');
        if (!$userId) {
            return redirect()->route('password.request');
        }

        $user = User::findOrFail($userId);
        $user->password = Hash::make($request->password);
        $user->save();

        // Log aktivitas
        ActivityLog::log('reset_password', 'User ' . $user->name . ' melakukan reset password');

        // Bersihkan session
        session()->forget('reset_user_id');

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
    }
}
