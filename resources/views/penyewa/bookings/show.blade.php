@extends('layouts.app')

@section('title', 'Detail Pemesanan ' . $booking->booking_code)

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('penyewa.bookings.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600">&larr; Kembali ke Daftar Pemesanan</a>
        <x-status-badge :status="$booking->status" />
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <p class="text-xs text-slate-500">Kode Pemesanan</p>
                    <h1 class="text-2xl font-extrabold text-slate-900">{{ $booking->booking_code }}</h1>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500">Total Biaya Sewa</p>
                    <p class="text-2xl font-extrabold text-indigo-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs text-slate-500">Kendaraan</p>
                    <p class="font-bold text-slate-900">{{ $booking->vehicle->name }}</p>
                    <p class="text-xs text-slate-500">{{ $booking->vehicle->plate_number }} &bull; {{ $booking->vehicle->transmission }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs text-slate-500">Periode Sewa ({{ $booking->total_days }} hari)</p>
                    <p class="font-bold text-slate-900">{{ $booking->start_date->format('d M Y') }} &ndash; {{ $booking->end_date->format('d M Y') }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 sm:col-span-2">
                    <p class="text-xs text-slate-500">Lokasi Pengambilan</p>
                    <p class="font-semibold text-slate-900">{{ $booking->pickup_location }}</p>
                </div>
            </div>

            @if($booking->admin_note)
                <div class="p-4 rounded-xl bg-sky-50 border border-sky-200 text-sm text-sky-900">
                    <span class="font-bold">Catatan Admin:</span> {{ $booking->admin_note }}
                </div>
            @endif

            <div class="flex flex-wrap gap-3 pt-2">
                @if($booking->status === 'approved')
                    <a href="{{ route('penyewa.payments.create', $booking) }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                        Konfirmasi Pembayaran
                    </a>
                @elseif($booking->status === 'pending')
                    <form method="POST" action="{{ route('penyewa.bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan pemesanan ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2.5 rounded-xl border border-rose-300 text-rose-600 hover:bg-rose-50 text-sm font-semibold cursor-pointer">
                            Batalkan Pemesanan
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 mb-4">Riwayat Konfirmasi Pembayaran</h2>
            @forelse($booking->payments as $payment)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 mb-3 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-900">{{ $payment->payment_method }}</span>
                        <x-status-badge :status="$payment->status" />
                    </div>
                    <p class="text-slate-700 font-semibold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                    <p class="text-slate-500">Pengirim: {{ $payment->sender_name }} ({{ $payment->payment_date->format('d M Y') }})</p>
                    <img src="{{ $payment->proof_url }}" alt="Bukti Pembayaran" class="w-full h-36 object-cover rounded-lg border border-slate-200">
                    @if($payment->admin_note)
                        <p class="text-slate-600 italic">Catatan: {{ $payment->admin_note }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada konfirmasi pembayaran yang dikirim.</p>
            @endforelse
        </div>
    </div>
@endsection
