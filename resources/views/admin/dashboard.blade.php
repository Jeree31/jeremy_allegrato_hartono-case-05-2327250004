@extends('layouts.app')

@section('title', 'Dashboard Admin — DriveNusa')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Administrator</h1>
            <p class="text-sm text-slate-500">Ringkasan operasional penyewaan kendaraan dan pemantauan kesehatan sistem.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.vehicles.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">+ Tambah Kendaraan</a>
            <a href="{{ route('admin.announcements.create') }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">+ Buat Pengumuman</a>
        </div>
    </div>

    {{-- KPI Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Penyewa Menunggu Verifikasi</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending_users'] }}</p>
            <a href="{{ route('admin.users.index', ['status' => 'pending']) }}" class="text-xs text-indigo-600 font-semibold mt-2 inline-block hover:underline">Verifikasi Sekarang &rarr;</a>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Pemesanan Menunggu Verifikasi</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $stats['pending_bookings'] }}</p>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="text-xs text-indigo-600 font-semibold mt-2 inline-block hover:underline">Tinjau Pesanan &rarr;</a>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Pembayaran Belum Diverifikasi</p>
            <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ $stats['pending_payments'] }}</p>
            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="text-xs text-indigo-600 font-semibold mt-2 inline-block hover:underline">Cek Bukti Bayar &rarr;</a>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-xs font-medium text-slate-500">Total Pendapatan Terverifikasi</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            <span class="text-xs text-slate-400 mt-2 inline-block">{{ $stats['available_vehicles'] }}/{{ $stats['total_vehicles'] }} unit tersedia</span>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-8">
        {{-- Chart.js Booking Status Overview --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 mb-4">Statistik Status Pemesanan</h2>
            <div class="h-60 flex items-center justify-center">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>

        {{-- Pending Users --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Pendaftar Akun Terbaru</h2>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($pendingUsers as $u)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ $u->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.users.approve', $u) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Terima</button>
                        </form>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-500">Tidak ada akun pending saat ini.</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Bookings --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Pemesanan Terbaru</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentBookings as $b)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $b->booking_code }}</p>
                            <p class="text-xs text-slate-500">{{ $b->user->name }} &bull; {{ $b->vehicle->name }}</p>
                        </div>
                        <x-status-badge :status="$b->status" />
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-500">Belum ada data pemesanan.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('bookingChart');
        if (ctx && typeof window.Chart !== 'undefined') {
            new window.Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'],
                    datasets: [{
                        data: [
                            {{ $bookingChart['pending'] }},
                            {{ $bookingChart['approved'] }},
                            {{ $bookingChart['completed'] }},
                            {{ $bookingChart['rejected'] }}
                        ],
                        backgroundColor: ['#f59e0b', '#10b981', '#6366f1', '#f43f5e'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
    });
</script>
@endpush
