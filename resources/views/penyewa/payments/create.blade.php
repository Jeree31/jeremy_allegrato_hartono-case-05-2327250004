@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran — ' . $booking->booking_code)

@section('content')
    <div class="max-w-xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-xs p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Konfirmasi Pembayaran</h1>
        <p class="text-sm text-slate-500 mb-6">
            Kode Booking: <strong>{{ $booking->booking_code }}</strong> &bull; Total Tagihan: <strong class="text-indigo-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
        </p>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 mb-6 space-y-1">
            <p class="font-bold text-slate-900">Rekening Pembayaran Resmi DriveNusa:</p>
            <p>Bank BCA: <strong>123-456-7890</strong> a.n. PT DriveNusa Rental</p>
            <p>Bank Mandiri: <strong>112-000-8899-112</strong> a.n. PT DriveNusa Rental</p>
        </div>

        <form method="POST" action="{{ route('penyewa.payments.store', $booking) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="Transfer BCA">Transfer BCA</option>
                        <option value="Transfer Mandiri">Transfer Mandiri</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Tunai">Tunai di Kantor</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nominal Transfer (Rp)</label>
                    <input type="number" name="amount" value="{{ old('amount', (int) $booking->total_price) }}" min="1000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Pemilik Rekening</label>
                    <input type="text" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Pembayaran</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Unggah Bukti Pembayaran (JPG/PNG)</label>
                <input type="file" name="proof_image" accept="image/*" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-slate-50">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan (Opsional)</label>
                <textarea name="notes" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('penyewa.bookings.show', $booking) }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm cursor-pointer">
                    Kirim Bukti Pembayaran
                </button>
            </div>
        </form>
    </div>
@endsection
