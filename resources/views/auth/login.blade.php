@extends('layouts.app')

@section('title', 'Login — DriveNusa')

@section('content')
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-8">
            <h1 class="text-2xl font-bold text-slate-900 mb-1">Masuk ke Aplikasi</h1>
            <p class="text-sm text-slate-500 mb-6">Masuk sebagai Penyewa atau Admin DriveNusa.</p>

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-sm cursor-pointer">
                    Masuk
                </button>
            </form>

            <div class="mt-5 flex items-center justify-between text-xs text-slate-500">
                <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Daftar Penyewa Baru</a>
                <a href="{{ route('status.check') }}" class="text-slate-600 hover:underline">Cek Status Pendaftaran</a>
            </div>
        </div>
    </div>
@endsection
