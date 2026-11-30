@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran — Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi Pembayaran Sewa</h1>
            <p class="text-sm text-slate-500">Periksa bukti pembayaran dari penyewa dan lakukan validasi.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('admin.payments.index') }}" class="px-3 py-2 rounded-xl border {{ $status === '' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200' }}">Semua</a>
            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'pending' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-700 border-slate-200' }}">Pending</a>
            <a href="{{ route('admin.payments.index', ['status' => 'verified']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'verified' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200' }}">Terverifikasi</a>
            <a href="{{ route('admin.payments.index', ['status' => 'rejected']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'rejected' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-700 border-slate-200' }}">Ditolak</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Booking &amp; Penyewa</th>
                    <th class="px-5 py-3.5">Metode &amp; Nominal</th>
                    <th class="px-5 py-3.5">Bukti Transfer</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($payments as $payment)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-900">{{ $payment->booking->booking_code }}</p>
                            <p class="text-xs text-slate-500">{{ $payment->user->name }} &bull; {{ $payment->booking->vehicle->name }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs">
                            <p class="font-semibold text-slate-900">{{ $payment->payment_method }} &mdash; Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                            <p class="text-slate-500">Pengirim: {{ $payment->sender_name }} ({{ $payment->payment_date->format('d M Y') }})</p>
                        </td>
                        <td class="px-5 py-4">
                            <a href="{{ $payment->proof_url }}" target="_blank" class="inline-block">
                                <img src="{{ $payment->proof_url }}" alt="Bukti Bayar" class="w-20 h-14 object-cover rounded-lg border border-slate-200 hover:opacity-80">
                            </a>
                        </td>
                        <td class="px-5 py-4">
                            <x-status-badge :status="$payment->status" />
                            @if($payment->admin_note)
                                <p class="text-[11px] text-slate-500 mt-1">{{ $payment->admin_note }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            @if($payment->status === 'pending')
                                <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Terima</button>
                                </form>
                                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="admin_note" value="">
                                    <button type="button" onclick="promptRejectPayment(this.form, 'Alasan penolakan pembayaran {{ $payment->booking->booking_code }}')" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Tolak</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Sudah diverifikasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada konfirmasi pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $payments->links() }}</div>
@endsection

@push('scripts')
<script>
    function promptRejectPayment(form, title) {
        if (typeof window.Swal !== 'undefined') {
            window.Swal.fire({
                title: title,
                input: 'text',
                inputPlaceholder: 'Misal: Bukti transfer buram / nominal tidak sesuai...',
                showCancelButton: true,
                confirmButtonText: 'Tolak Pembayaran',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#e11d48',
                inputValidator: (v) => !v ? 'Alasan penolakan wajib diisi!' : null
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
