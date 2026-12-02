@extends('layouts.app')

@section('title', 'Tambah Kendaraan â€” Admin')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-xs p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Tambah Armada Kendaraan</h1>

        <form method="POST" action="{{ route('admin.vehicles.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Kendaraan</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Merek</label>
                    <input type="text" name="brand" value="{{ old('brand') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Warna Kendaraan</label>
                    <input type="text" name="warna" value="{{ old('warna') }}" placeholder="Contoh: Hitam" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe</label>
                    <select name="type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="mobil">Mobil MPV</option>
                        <option value="suv">SUV</option>
                        <option value="minibus">Minibus</option>
                        <option value="motor">Motor</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Polisi</label>
                    <input type="text" name="plate_number" value="{{ old('plate_number') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun</label>
                    <input type="number" name="year" value="{{ old('year', 2024) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Transmisi</label>
                    <select name="transmission" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="Automatic">Automatic</option>
                        <option value="Manual">Manual</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Bahan Bakar</label>
                    <input type="text" name="fuel_type" value="{{ old('fuel_type', 'Bensin') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kapasitas Penumpang</label>
                    <input type="number" name="capacity" value="{{ old('capacity', 4) }}" min="1" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tarif Sewa / Hari (Rp)</label>
                    <input type="number" name="price_per_day" value="{{ old('price_per_day', 350000) }}" min="10000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Status Unit</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="tersedia">Tersedia</option>
                        <option value="disewa">Sedang Disewa</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('description') }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Kendaraan (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-slate-50">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Video Pratinjau MP4 (Opsional)</label>
                    <input type="file" name="video" accept="video/mp4,video/webm" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-slate-50">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.vehicles.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">Simpan Kendaraan</button>
            </div>
        </form>
    </div>
@endsection
