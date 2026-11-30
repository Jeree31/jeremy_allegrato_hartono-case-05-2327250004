@extends('layouts.app')

@section('title', 'Status Akun Saya — DriveNusa')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-xs p-8">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Status Pendaftaran Akun</h1>
                <p class="text-sm text-slate-500">Informasi verifikasi keanggotaan penyewa Anda</p>
            </div>
            <x-status-badge :status="$user->account_status" />
        </div>

        <div class="grid sm:grid-cols-2 gap-4 mb-6 text-sm">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs text-slate-500">Nama Lengkap</p>
                <p class="font-semibold text-slate-900">{{ $user->name }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs text-slate-500">Email</p>
                <p class="font-semibold text-slate-900">{{ $user->email }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs text-slate-500">NIK</p>
                <p class="font-semibold text-slate-900">{{ $user->nik ?? '-' }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs text-slate-500">No. Telepon</p>
                <p class="font-semibold text-slate-900">{{ $user->phone ?? '-' }}</p>
            </div>
        </div>

        @if($user->account_status === 'pending')
            <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-sm text-amber-900">
                <p class="font-bold mb-1">Akun Menunggu Verifikasi Admin</p>
                <p>Anda sudah dapat masuk untuk melihat status akun dan pengumuman, namun fitur pemesanan kendaraan baru akan aktif setelah Admin menyetujui pendaftaran Anda.</p>
            </div>
        @elseif($user->account_status === 'rejected')
            <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-sm text-rose-900">
                <p class="font-bold mb-1">Pendaftaran Akun Ditolak</p>
                <p>Alasan Admin: <strong>{{ $user->rejection_reason ?: 'Data pendaftaran belum memenuhi persyaratan.' }}</strong></p>
            </div>
        @else
            <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="font-bold">Akun Anda Telah Disetujui!</p>
                    <p>Anda sekarang dapat melakukan pemesanan sewa kendaraan.</p>
                </div>
                <a href="{{ route('penyewa.dashboard') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-xs text-center hover:bg-emerald-700">
                    Buka Dashboard Penyewa
                </a>
            </div>
        @endif
    </div>
@endsection
