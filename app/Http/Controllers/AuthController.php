<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'nik' => ['required', 'string', 'min:10', 'max:25'],
            'address' => ['required', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'nik' => $validated['nik'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_PENYEWA,
            'account_status' => User::STATUS_PENDING,
        ]);

        Auth::login($user);

        return redirect()
            ->route('account.status')
            ->with('success', 'Pendaftaran akun berhasil! Akun Anda sedang menunggu verifikasi dari Admin.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin!');
        }

        if ($user->account_status !== User::STATUS_APPROVED) {
            return redirect()
                ->route('account.status')
                ->with('info', 'Status pendaftaran akun Anda ditampilkan di bawah ini.');
        }

        return redirect()->route('penyewa.dashboard')->with('success', 'Login berhasil. Selamat datang di DriveNusa!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari aplikasi.');
    }

    public function checkStatusForm(Request $request)
    {
        $checkedUser = null;
        $email = $request->query('email');

        if ($email) {
            $checkedUser = User::where('email', $email)
                ->where('role', User::ROLE_PENYEWA)
                ->first();
        }

        return view('auth.check-status', compact('checkedUser', 'email'));
    }

    public function checkStatusLookup(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        return redirect()->route('status.check', ['email' => $request->string('email')]);
    }

    public function accountStatus()
    {
        $user = Auth::user();
        return view('auth.account-status', compact('user'));
    }
}
