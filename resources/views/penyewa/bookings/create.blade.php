@extends('layouts.app')

@section('title', 'Buat Pemesanan Sewa Kendaraan — DriveNusa')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-xs p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Pemesanan Sewa Kendaraan</h1>
        <p class="text-sm text-slate-500 mb-6">Pilih armada dan tanggal sewa. Total biaya dihitung otomatis berdasarkan jumlah hari.</p>

        <form method="POST" action="{{ route('penyewa.bookings.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih Kendaraan</label>
                <select id="vehicle_id" name="vehicle_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Kendaraan --</option>
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}" data-price="{{ $v->price_per_day }}" @selected(old('vehicle_id', $selectedVehicleId) == $v->id)>
                            {{ $v->name }} ({{ $v->plate_number }}) &mdash; Rp {{ number_format($v->price_per_day, 0, ',', '.') }}/hari
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Mulai Sewa</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Selesai Sewa</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-indigo-700">Estimasi Durasi &amp; Total Biaya</p>
                    <p id="estimate_days" class="text-sm font-bold text-indigo-950">-</p>
                </div>
                <p id="estimate_total" class="text-xl font-extrabold text-indigo-700">Rp 0</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Lokasi Pengambilan</label>
                <input type="text" name="pickup_location" value="{{ old('pickup_location', 'Kantor Pusat DriveNusa - Jl. Rajawali Palembang') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                <textarea name="notes" rows="3" placeholder="Contoh: membutuhkan helm tambahan atau kursi bayi..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('penyewa.bookings.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm cursor-pointer">
                    Ajukan Pemesanan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function updateEstimate() {
        const select = document.getElementById('vehicle_id');
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const daysEl = document.getElementById('estimate_days');
        const totalEl = document.getElementById('estimate_total');

        const selectedOption = select.options[select.selectedIndex];
        const pricePerDay = parseFloat(selectedOption?.dataset?.price || 0);
        const start = new Date(startInput.value);
        const end = new Date(endInput.value);

        if (!isNaN(start) && !isNaN(end) && end >= start && pricePerDay > 0) {
            const diffDays = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;
            const total = diffDays * pricePerDay;
            daysEl.textContent = `${diffDays} Hari x Rp ${pricePerDay.toLocaleString('id-ID')}`;
            totalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        } else {
            daysEl.textContent = 'Pilih kendaraan & rentang tanggal yang valid';
            totalEl.textContent = 'Rp 0';
        }
    }

    document.getElementById('vehicle_id').addEventListener('change', updateEstimate);
    document.getElementById('start_date').addEventListener('change', updateEstimate);
    document.getElementById('end_date').addEventListener('change', updateEstimate);
    updateEstimate();
</script>
@endpush
