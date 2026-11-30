<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DriveNusa - Aplikasi Penyewaan Kendaraan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">

    {{-- Top Navigation --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-xl text-slate-900 tracking-tight">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-indigo-600 text-white shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                        </svg>
                    </span>
                    <span>Drive<span class="text-indigo-600">Nusa</span></span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Katalog Kendaraan</a>
                    <a href="{{ route('announcements.public') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('announcements.public') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pengumuman</a>

                    @guest
                        <a href="{{ route('status.check') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('status.check') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Cek Status Akun</a>
                    @endguest

                    @auth
                        @if(auth()->user()->isPenyewa())
                            @if(auth()->user()->isApproved())
                                <a href="{{ route('penyewa.dashboard') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('penyewa.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Dashboard</a>
                                <a href="{{ route('penyewa.bookings.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('penyewa.bookings.*') || request()->routeIs('penyewa.payments.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pemesanan Saya</a>
                                <a href="{{ route('penyewa.bookings.create') }}" class="px-3 py-2 rounded-lg text-indigo-700 bg-indigo-50 hover:bg-indigo-100">+ Sewa Sekarang</a>
                            @else
                                <a href="{{ route('account.status') }}" class="px-3 py-2 rounded-lg bg-amber-50 text-amber-800">Status Pendaftaran</a>
                            @endif
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Dashboard Admin</a>
                            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Penyewa</a>
                            <a href="{{ route('admin.vehicles.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.vehicles.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Kendaraan</a>
                            <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.bookings.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pemesanan</a>
                            <a href="{{ route('admin.payments.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.payments.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pembayaran</a>
                            <a href="{{ route('admin.announcements.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.announcements.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Kelola Pengumuman</a>
                            <a href="{{ route('admin.alerts.index') }}" class="px-3 py-2 rounded-lg flex items-center gap-1.5 {{ request()->routeIs('admin.alerts.*') ? 'bg-rose-50 text-rose-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <span>Alert Sistem</span>
                                @if(isset($systemHealth) && $systemHealth['active_alerts']->isNotEmpty())
                                    <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold rounded-full bg-rose-600 text-white">
                                        {{ $systemHealth['active_alerts']->count() }}
                                    </span>
                                @endif
                            </a>
                        @endif
                    @endauth
                </nav>

                <div class="flex items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="px-3.5 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 rounded-lg hover:bg-slate-100">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs">Daftar Penyewa</a>
                    @else
                        <div class="hidden sm:flex flex-col text-right mr-1">
                            <span class="text-xs font-semibold text-slate-900">{{ auth()->user()->name }}</span>
                            <span class="text-[11px] uppercase tracking-wider text-indigo-600 font-semibold">{{ auth()->user()->role }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50 rounded-lg border border-rose-200 cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    {{-- Global Alert Notification Banner when application has issues --}}
    @if(isset($systemHealth) && $systemHealth['active_alerts']->isNotEmpty())
        <div class="bg-rose-600 text-white border-b border-rose-700" role="alert">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
                @foreach($systemHealth['active_alerts']->take(2) as $alert)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 {{ !$loop->first ? 'mt-2 pt-2 border-t border-rose-500/60' : '' }}">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 shrink-0 mt-0.5 text-amber-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                            </svg>
                            <div class="text-sm">
                                <span class="font-bold uppercase tracking-wide text-amber-200">[ALERT {{ strtoupper($alert->level) }}]</span>
                                <span class="font-semibold">{{ $alert->title }}:</span>
                                <span class="text-rose-50">{{ $alert->message }}</span>
                            </div>
                        </div>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.alerts.index') }}" class="shrink-0 inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold bg-white text-rose-700 hover:bg-rose-50">
                                    Kelola Alert
                                </a>
                            @endif
                        @endauth
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Flash Messages --}}
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @foreach(['success' => 'emerald', 'warning' => 'amber', 'error' => 'rose', 'info' => 'sky'] as $key => $color)
            @if(session($key))
                <div class="mb-3 rounded-xl border border-{{ $color }}-200 bg-{{ $color }}-50 px-4 py-3 text-sm text-{{ $color }}-800 flex items-center justify-between shadow-xs">
                    <span>{{ session($key) }}</span>
                </div>
            @endif
        @endforeach

        @if($errors->any())
            <div class="mb-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold mb-1">Terdapat kesalahan pada input Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div>
                <span class="font-semibold text-slate-700">DriveNusa Rental</span> &mdash; Sistem Informasi Penyewaan Kendaraan Berbasis Web (Laravel &amp; MySQL).
            </div>
            <div class="flex items-center gap-3">
                @if(isset($systemHealth) && $systemHealth['healthy'])
                    <span class="inline-flex items-center gap-1.5 text-emerald-700 font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Status Sistem: Normal
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-rose-700 font-medium">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span> Status Sistem: Terdeteksi Gangguan
                    </span>
                @endif
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof window.Swal !== 'undefined') {
                @if(session('success'))
                    window.Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 3200 });
                @elseif(session('error'))
                    window.Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: @json(session('error')), showConfirmButton: false, timer: 3800 });
                @elseif(session('warning'))
                    window.Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: @json(session('warning')), showConfirmButton: false, timer: 3800 });
                @endif
            }
        });
    </script>
</body>
</html>
