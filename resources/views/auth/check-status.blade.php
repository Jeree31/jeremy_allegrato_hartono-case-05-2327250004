@extends('layouts.app')

@section('title', 'Cek Status Pendaftaran Akun — DriveNusa')

@section('content')
    <div class="max-w-xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-xs p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Cek Status Pendaftaran Akun</h1>
        <p class="text-sm text-slate-500 mb-6">Masukkan alamat email yang Anda daftarkan untuk mengetahui status verifikasi oleh Admin.</p>

        <form method="POST" action="{{ route('status.lookup') }}" class="flex gap-2 mb-6">
            @csrf
            <input type="email" name="email" value="{{ old('email', $email) }}" placeholder="contoh: siti.pending@drivenusa.test" required class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">
                Cek Status
            </button>
        </form>

        @if($email)
            @if($checkedUser)
                <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-xs text-slate-500">Nama Pendaftar</p>
                            <p class="font-bold text-slate-900">{{ $checkedUser->name }}</p>
                        </div>
                        <x-status-badge :status="$checkedUser->account_status" />
                    </div>
                    <div class="text-xs text-slate-600">
                        <p>Email: <span class="font-medium">{{ $checkedUser->email }}</span></p>
                        <p>Tanggal Daftar: <span class="font-medium">{{ $checkedUser->created_at->format('d M Y, H:i') }}</span></p>
                    </div>
                    @if($checkedUser->account_status === 'rejected' && $checkedUser->rejection_reason)
                        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800">
                            <span class="font-bold">Alasan Penolakan:</span> {{ $checkedUser->rejection_reason }}
                        </div>
                    @elseif($checkedUser->account_status === 'approved')
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                            Akun Anda sudah aktif! Silakan <a href="{{ route('login') }}" class="font-bold underline">login ke aplikasi</a> untuk mulai menyewa kendaraan.
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                            Pendaftaran Anda sedang dalam antrean verifikasi Admin. Mohon tunggu maksimal 1x24 jam.
                        </div>
                    @endif
                </div>
            @else
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-700">
                    Email <strong>{{ $email }}</strong> tidak ditemukan dalam data pendaftaran penyewa.
                </div>
            @endif
        @endif
    </div>
@endsection
