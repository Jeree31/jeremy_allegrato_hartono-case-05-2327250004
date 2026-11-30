@extends('layouts.app')

@section('title', $vehicle->name . ' — Detail Kendaraan')

@section('content')
    <div class="mb-4">
        <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">&larr; Kembali ke Katalog</a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="grid lg:grid-cols-2 gap-8 p-6 lg:p-8">
            <div class="space-y-4">
                <div class="rounded-2xl overflow-hidden bg-slate-100 aspect-video border border-slate-200">
                    <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->name }}" class="w-full h-full object-cover">
                </div>

                @if($vehicle->video_url)
                    <div class="rounded-2xl bg-slate-900 p-3">
                        <p class="text-xs font-semibold text-slate-300 mb-2">Video Pratinjau Kendaraan</p>
                        <video class="w-full rounded-xl aspect-video bg-black" controls preload="metadata">
                            <source src="{{ $vehicle->video_url }}" type="video/mp4">
                            Browser Anda tidak mendukung pemutar video.
                        </video>
                    </div>
                @endif
            </div>

            <div class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <x-status-badge :status="$vehicle->status" />
                        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">{{ $vehicle->brand }} &bull; {{ $vehicle->type }}</span>
                    </div>
                    <h1 class="text-3xl font-extrabold text-slate-900 mb-3">{{ $vehicle->name }}</h1>
                    <p class="text-slate-600 text-sm leading-relaxed mb-6">{{ $vehicle->description ?: 'Kendaraan terawat siap pakai untuk perjalanan Anda.' }}</p>

                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-xs text-slate-500">Nomor Polisi</p>
                            <p class="font-bold text-slate-900">{{ $vehicle->plate_number }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-xs text-slate-500">Tahun Perakitan</p>
                            <p class="font-bold text-slate-900">{{ $vehicle->year }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-xs text-slate-500">Transmisi &amp; BBM</p>
                            <p class="font-bold text-slate-900">{{ $vehicle->transmission }} / {{ $vehicle->fuel_type }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-xs text-slate-500">Kapasitas</p>
                            <p class="font-bold text-slate-900">{{ $vehicle->capacity }} Penumpang</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-indigo-50 border border-indigo-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-xs text-indigo-700 font-medium">Tarif Sewa Harian</p>
                        <p class="text-2xl font-extrabold text-indigo-950">Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }} <span class="text-sm font-normal text-indigo-700">/ hari</span></p>
                    </div>

                    @auth
                        @if(auth()->user()->isPenyewa())
                            <a href="{{ route('penyewa.bookings.create', ['vehicle_id' => $vehicle->id]) }}" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-sm text-center">
                                Pesan Kendaraan Ini
                            </a>
                        @else
                            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm text-center">
                                Edit Data Unit
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-sm text-center">
                            Masuk untuk Memesan
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endsection
