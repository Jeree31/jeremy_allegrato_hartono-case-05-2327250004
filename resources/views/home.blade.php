@extends('layouts.app')

@section('title', 'DriveNusa â€” Penyewaan Kendaraan Terpercaya')

@section('content')
    {{-- Hero Section with Multimedia Video Showcase --}}
    <section class="relative overflow-hidden rounded-3xl bg-slate-900 text-white shadow-xl mb-10">
        <div class="grid lg:grid-cols-2 gap-8 items-center p-8 lg:p-12">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-200 text-xs font-semibold mb-4">
                    Layanan Rental Kendaraan Online 24/7
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
                    Sewa Kendaraan Lebih Mudah, Cepat &amp; Terverifikasi
                </h1>
                <p class="text-slate-300 text-base sm:text-lg mb-6 leading-relaxed">
                    Pilih armada terbaik mulai dari MPV keluarga, SUV tangguh, minibus wisata, hingga motor matik. Proses pemesanan, verifikasi akun, dan konfirmasi pembayaran transparan dalam satu platform.
                </p>
                <div class="flex flex-wrap gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 font-semibold text-sm shadow-lg shadow-indigo-600/30 transition">
                            Daftar Akun Penyewa
                        </a>
                        <a href="{{ route('status.check') }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 font-semibold text-sm border border-white/20 transition">
                            Cek Status Pendaftaran
                        </a>
                    @else
                        @if(auth()->user()->isPenyewa() && auth()->user()->isApproved())
                            <a href="{{ route('penyewa.bookings.create') }}" class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 font-semibold text-sm shadow-lg shadow-indigo-600/30 transition">
                                Buat Pemesanan Baru
                            </a>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 font-semibold text-sm shadow-lg shadow-indigo-600/30 transition">
                                Buka Panel Admin
                            </a>
                        @endif
                    @endguest
                    <a href="#katalog" class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 font-semibold text-sm border border-slate-700 transition">
                        Lihat Armada
                    </a>
                </div>
            </div>

            {{-- Multimedia Video Player --}}
            <div class="bg-slate-800/80 border border-slate-700 rounded-2xl p-3 shadow-2xl">
                <div class="flex items-center justify-between px-2 pb-2 text-xs text-slate-300">
                    <span class="font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        Video Showcase Armada DriveNusa
                    </span>
                    <span class="text-slate-400">MP4 Multimedia</span>
                </div>
                <video class="w-full rounded-xl aspect-video bg-black object-cover" controls preload="metadata" poster="{{ asset('media/vehicles/avanza.jpg') }}">
                    <source src="{{ asset('media/videos/showcase.mp4') }}" type="video/mp4">
                    Browser Anda tidak mendukung pemutar video HTML5.
                </video>
            </div>
        </div>
    </section>

    {{-- Pengumuman Terbaru --}}
    @if($announcements->isNotEmpty())
        <section class="mb-10">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Pengumuman &amp; Informasi Terkini</h2>
                    <p class="text-sm text-slate-500">Pembaruan resmi dari pengelola DriveNusa Rental</p>
                </div>
                <a href="{{ route('announcements.public') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Lihat Semua &rarr;</a>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($announcements as $item)
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <x-status-badge :status="$item->category" />
                                <span class="text-xs text-slate-400">{{ optional($item->published_at ?? $item->created_at)->format('d M Y') }}</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm mb-2 line-clamp-2">{{ $item->title }}</h3>
                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">{{ $item->content }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Katalog Kendaraan --}}
    <section id="katalog">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Katalog Armada Kendaraan</h2>
                <p class="text-sm text-slate-500">Pilih kendaraan sesuai kebutuhan perjalanan Anda</p>
            </div>

            <form method="GET" action="{{ route('home') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / merek..." class="px-3.5 py-2 text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <select name="type" class="px-3.5 py-2 text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Tipe</option>
                    <option value="mobil" @selected(request('type') === 'mobil')>Mobil MPV</option>
                    <option value="suv" @selected(request('type') === 'suv')>SUV</option>
                    <option value="minibus" @selected(request('type') === 'minibus')>Minibus</option>
                    <option value="motor" @selected(request('type') === 'motor')>Motor</option>
                </select>
                <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-xl bg-slate-900 text-white hover:bg-slate-800 cursor-pointer">Filter</button>
            </form>
        </div>

        @if($vehicles->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                Belum ada kendaraan yang sesuai dengan filter pencarian.
            </div>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($vehicles as $vehicle)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
                        <div class="relative aspect-video bg-slate-100 overflow-hidden">
                            <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->name }}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <x-status-badge :status="$vehicle->status" />
                            </div>
                            <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-slate-900/80 text-white text-[11px] font-semibold uppercase">
                                {{ $vehicle->type }}
                            </span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wide">{{ $vehicle->brand }} &bull; {{ $vehicle->year }}</p>
                                <h3 class="font-bold text-slate-900 text-base mt-0.5 mb-2">{{ $vehicle->name }}</h3>
                                <div class="flex flex-wrap gap-2 text-xs text-slate-500 mb-4">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100">{{ $vehicle->transmission }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100">{{ $vehicle->capacity }} Kursi</span>
<span class="px-2 py-0.5 rounded-md bg-slate-100">Warna: {{ $vehicle->warna ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100">{{ $vehicle->plate_number }}</span>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-lg font-extrabold text-slate-900">Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }}</span>
                                    <span class="text-xs text-slate-500">/hari</span>
                                </div>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="px-3.5 py-2 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white text-xs font-semibold transition">
                                    Detail &amp; Sewa
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
