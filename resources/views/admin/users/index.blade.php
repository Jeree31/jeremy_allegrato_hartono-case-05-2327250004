@extends('layouts.app')

@section('title', 'Verifikasi Akun Penyewa — Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi Pendaftaran Akun Penyewa</h1>
            <p class="text-sm text-slate-500">Setujui atau tolak pendaftaran akun calon penyewa kendaraan.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-xl border {{ $status === '' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200' }}">Semua</a>
            <a href="{{ route('admin.users.index', ['status' => 'pending']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'pending' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-700 border-slate-200' }}">Pending</a>
            <a href="{{ route('admin.users.index', ['status' => 'approved']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'approved' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200' }}">Disetujui</a>
            <a href="{{ route('admin.users.index', ['status' => 'rejected']) }}" class="px-3 py-2 rounded-xl border {{ $status === 'rejected' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-700 border-slate-200' }}">Ditolak</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Nama &amp; Email</th>
                    <th class="px-5 py-3.5">NIK &amp; Telepon</th>
                    <th class="px-5 py-3.5">Alamat</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $u)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-900">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ $u->email }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs">
                            <p class="font-semibold text-slate-800">NIK: {{ $u->nik ?: '-' }}</p>
                            <p class="text-slate-500">HP: {{ $u->phone ?: '-' }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-600 max-w-xs">
                            {{ $u->address ?: '-' }}
                            @if($u->rejection_reason)
                                <p class="mt-1 text-rose-600 font-medium">Alasan tolak: {{ $u->rejection_reason }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4"><x-status-badge :status="$u->account_status" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            @if($u->account_status !== 'approved')
                                <form method="POST" action="{{ route('admin.users.approve', $u) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Terima</button>
                                </form>
                            @endif
                            @if($u->account_status !== 'rejected')
                                <form method="POST" action="{{ route('admin.users.reject', $u) }}" class="inline reject-user-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="rejection_reason" value="">
                                    <button type="button" onclick="promptReject(this.form, 'Masukkan alasan penolakan akun {{ addslashes($u->name) }}')" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Tolak</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-slate-500">Tidak ada data penyewa ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection

@push('scripts')
<script>
    function promptReject(form, title) {
        if (typeof window.Swal !== 'undefined') {
            window.Swal.fire({
                title: title,
                input: 'text',
                inputPlaceholder: 'Tuliskan alasan penolakan...',
                showCancelButton: true,
                confirmButtonText: 'Tolak',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#e11d48',
                inputValidator: (value) => !value ? 'Alasan penolakan wajib diisi!' : null
            }).then((result) => {
                if (result.isConfirmed) {
                    form.querySelector('input[name="rejection_reason"]').value = result.value;
                    form.submit();
                }
            });
        } else {
            const reason = window.prompt(title);
            if (reason && reason.trim()) {
                form.querySelector('input[name="rejection_reason"]').value = reason.trim();
                form.submit();
            }
        }
    }
</script>
@endpush
