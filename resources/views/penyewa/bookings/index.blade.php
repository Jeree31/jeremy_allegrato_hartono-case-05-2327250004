@extends('layouts.app')

@section('title', 'Pemesanan Saya — DriveNusa')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Status Pemesanan Sewa Kendaraan</h1>
            <p class="text-sm text-slate-500">Pantau status verifikasi pesanan dan konfirmasi pembayaran Anda.</p>
        </div>
        <a href="{{ route('penyewa.bookings.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
            + Pesan Kendaraan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Kode Booking</th>
                    <th class="px-5 py-3.5">Kendaraan</th>
                    <th class="px-5 py-3.5">Periode Sewa</th>
                    <th class="px-5 py-3.5">Total Biaya</th>
                    <th class="px-5 py-3.5">Status Pesanan</th>
                    <th class="px-5 py-3.5">Pembayaran</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 font-bold text-slate-900">{{ $booking->booking_code }}</td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-900">{{ $booking->vehicle->name }}</p>
                            <p class="text-xs text-slate-500">{{ $booking->vehicle->plate_number }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-600">
                            {{ $booking->start_date->format('d M Y') }} &ndash; {{ $booking->end_date->format('d M Y') }}
                            <span class="block text-slate-400">({{ $booking->total_days }} hari)</span>
                        </td>
                        <td class="px-5 py-4 font-semibold text-slate-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-4"><x-status-badge :status="$booking->status" /></td>
                        <td class="px-5 py-4">
                            @if($booking->latestPayment)
                                <x-status-badge :status="$booking->latestPayment->status" />
                            @else
                                <span class="text-xs text-slate-400">Belum bayar</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('penyewa.bookings.show', $booking) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700">Detail</a>
                            @if($booking->status === 'approved' && (!$booking->latestPayment || $booking->latestPayment->status === 'rejected'))
                                <a href="{{ route('penyewa.payments.create', $booking) }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-xs font-semibold text-white">Bayar</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">Belum ada data pemesanan sewa kendaraan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection
