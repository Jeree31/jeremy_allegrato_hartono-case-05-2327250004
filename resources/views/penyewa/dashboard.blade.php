@extends('layouts.app')

@section('title', 'Dashboard Penyewa — DriveNusa')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Halo, {{ $user->name }}</h1>
            <p class="text-sm text-slate-500">Kelola pemesanan sewa kendaraan dan konfirmasi pembayaran Anda.</p>
        </div>
        <a href="{{ route('penyewa.bookings.create') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-xs">
            + Pesan Kendaraan Baru
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Total Pemesanan</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_bookings'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Menunggu Verifikasi</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending_bookings'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Disetujui</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved_bookings'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Unit Tersedia</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $stats['available_vehicles'] }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Pemesanan Terakhir</h2>
                <a href="{{ route('penyewa.bookings.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentBookings as $booking)
                    <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-slate-900">{{ $booking->booking_code }}</span>
                                <x-status-badge :status="$booking->status" />
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $booking->vehicle->name }} &bull; {{ $booking->start_date->format('d M Y') }} s/d {{ $booking->end_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold text-slate-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            <a href="{{ route('penyewa.bookings.show', $booking) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700">Detail</a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-500">Anda belum memiliki riwayat pemesanan sewa kendaraan.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Pengumuman</h2>
                <a href="{{ route('announcements.public') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Semua</a>
            </div>
            <div class="p-5 space-y-4">
                @forelse($announcements as $item)
                    <div class="pb-4 border-b border-slate-100 last:border-0 last:pb-0">
                        <x-status-badge :status="$item->category" />
                        <h3 class="font-bold text-sm text-slate-900 mt-1.5">{{ $item->title }}</h3>
                        <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $item->content }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pengumuman aktif.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
