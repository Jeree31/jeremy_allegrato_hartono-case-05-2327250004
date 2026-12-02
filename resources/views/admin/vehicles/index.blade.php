@extends('layouts.app')

@section('title', 'Kelola Kendaraan â€” Admin')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Kelola Data Kendaraan</h1>
            <p class="text-sm text-slate-500">Tambah, ubah, atau hapus armada rental beserta gambar dan video multimedia.</p>
        </div>
        <a href="{{ route('admin.vehicles.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
            + Tambah Kendaraan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Unit</th>
                    <th class="px-5 py-3.5">Tipe &amp; Plat</th>
                    <th class="px-5 py-3.5">Spesifikasi</th>
                    <th class="px-5 py-3.5">Tarif / Hari</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($vehicles as $vehicle)
                    <tr>
                        <td class="px-5 py-4 flex items-center gap-3">
                            <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->name }}" class="w-16 h-11 object-cover rounded-lg border border-slate-200 shrink-0">
                            <div>
                                <p class="font-bold text-slate-900">{{ $vehicle->name }}</p>
                                <p class="text-xs text-slate-500">{{ $vehicle->brand }} &bull; {{ $vehicle->year }}</p>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-xs">
                            <span class="uppercase font-semibold text-indigo-600">{{ $vehicle->type }}</span>
                            <p class="font-mono text-slate-700 mt-0.5">{{ $vehicle->plate_number }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-600">
                            {{ $vehicle->transmission }} &bull; {{ $vehicle->capacity }} Kursi &bull; Warna: {{ $vehicle->warna ?? "-" }}
                        </td>
                        <td class="px-5 py-4 font-semibold text-slate-900">Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }}</td>
                        <td class="px-5 py-4"><x-status-badge :status="$vehicle->status" /></td>
                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700">Ubah</a>
                            <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" class="inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-xs font-semibold text-rose-600 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data kendaraan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $vehicles->links() }}</div>
@endsection
