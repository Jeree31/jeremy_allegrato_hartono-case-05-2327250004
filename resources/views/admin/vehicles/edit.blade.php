@extends('layouts.app')

@section('title', 'Edit Kendaraan Ã¢â‚¬â€ Admin')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-xs p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Data Kendaraan</h1>

        <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Kendaraan</label>
                    <input type="text" name="name" value="{{ old('name', $vehicle->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Merek</label>
                    <input type="text" name="brand" value="{{ old('brand', $vehicle->brand) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Warna Kendaraan</label>
                    <input type="text" name="warna" value="{{ old('warna', $vehicle->warna) }}" placeholder="Contoh: Hitam" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe</label>
                    <select name="type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        @foreach(['mobil' => 'Mobil MPV', 'suv' => 'SUV', 'minibus' => 'Minibus', 'motor' => 'Motor'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('type', $vehicle->type) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Polisi</label>
                    <input type="text" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun</label>
                    <input type="number" name="year" value="{{ old('year', $vehicle->year) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Transmisi</label>
                    <select name="transmission" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="Automatic" @selected(old('transmission', $vehicle->transmission) === 'Automatic')>Automatic</option>
                        <option value="Manual" @selected(old('transmission', $vehicle->transmission) === 'Manual')>Manual</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Bahan Bakar</label>
                    <input type="text" name="fuel_type" value="{{ old('fuel_type', $vehicle->fuel_type) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kapasitas Penumpang</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $vehicle->capacity) }}" min="1" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tarif Sewa / Hari (Rp)</label>
                    <input type="number" name="price_per_day" value="{{ old('price_per_day', (int) $vehicle->price_per_day) }}" min="10000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Status Unit</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="tersedia" @selected(old('status', $vehicle->status) === 'tersedia')>Tersedia</option>
                        <option value="disewa" @selected(old('status', $vehicle->status) === 'disewa')>Sedang Disewa</option>
                        <option value="maintenance" @selected(old('status', $vehicle->status) === 'maintenance')>Maintenance</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('description', $vehicle->description) }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Ganti Foto (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-slate-50">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Ganti Video MP4 (Opsional)</label>
                    <input type="file" name="video" accept="video/mp4,video/webm" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-slate-50">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.vehicles.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
