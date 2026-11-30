@extends('layouts.app')

@section('title', 'Verifikasi Pemesanan — Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi Pemesanan Sewa Kendaraan</h1>
            <p class="text-sm text-slate-500">Setujui, tolak, atau tandai selesai transaksi pemesanan sewa.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 rounded-xl border {{ $status === '' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200' }}">Semua</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'pending' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-700 border-slate-200' }}">Pending</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'approved']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'approved' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200' }}">Disetujui</a>
            <a href="{{ route('admin.bookings.index', ['status' => 'completed']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'completed' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200' }}">Selesai</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Kode &amp; Penyewa</th>
                    <th class="px-5 py-3.5">Kendaraan</th>
                    <th class="px-5 py-3.5">Jadwal &amp; Biaya</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-900">{{ $booking->booking_code }}</p>
                            <p class="text-xs text-slate-500">{{ $booking->user->name }} ({{ $booking->user->phone }})</p>
                        </td>
                        <td class="px-5 py-4 text-xs">
                            <p class="font-semibold text-slate-900">{{ $booking->vehicle->name }}</p>
                            <p class="text-slate-500">{{ $booking->pickup_location }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs">
                            <p class="text-slate-700">{{ $booking->start_date->format('d M Y') }} &ndash; {{ $booking->end_date->format('d M Y') }} ({{ $booking->total_days }} hari)</p>
                            <p class="font-bold text-indigo-700 mt-0.5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <x-status-badge :status="$booking->status" />
                            @if($booking->admin_note)
                                <p class="text-[11px] text-slate-500 mt-1 max-w-xs">{{ $booking->admin_note }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            @if($booking->status === 'pending')
                                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Terima</button>
                                </form>
                                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="admin_note" value="">
                                    <button type="button" onclick="promptRejectBooking(this.form, 'Alasan penolakan {{ $booking->booking_code }}')" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Tolak</button>
                                </form>
                            @elseif($booking->status === 'approved')
                                <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold cursor-pointer">Tandai Selesai</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Selesai diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada data pemesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection

@push('scripts')
<script>
    function promptRejectBooking(form, title) {
        if (typeof window.Swal !== 'undefined') {
            window.Swal.fire({
                title: title,
                input: 'text',
                inputPlaceholder: 'Tuliskan alasan penolakan...',
                showCancelButton: true,
                confirmButtonText: 'Tolak Pesanan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#e11d48',
                inputValidator: (v) => !v ? 'Alasan wajib diisi!' : null
            }).then((res) => {
                if (res.isConfirmed) {
                    form.querySelector('input[name="admin_note"]').value = res.value;
                    form.submit();
                }
            });
        } else {
            const val = window.prompt(title);
            if (val && val.trim()) {
                form.querySelector('input[name="admin_note"]').value = val.trim();
                form.submit();
            }
        }
    }
</script>
@endpush
