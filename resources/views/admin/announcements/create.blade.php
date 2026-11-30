@extends('layouts.app')

@section('title', 'Tambah Pengumuman — Admin')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-xs p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Buat Pengumuman Baru</h1>

        <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Pengumuman</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="info">Informasi</option>
                    <option value="promo">Promo</option>
                    <option value="peringatan">Peringatan</option>
                    <option value="pemeliharaan">Pemeliharaan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Isi Pengumuman</label>
                <textarea name="content" rows="5" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('content') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Gambar Banner (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-slate-50">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-indigo-600">
                <span>Tampilkan pengumuman (Aktif)</span>
            </label>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold cursor-pointer">Terbitkan</button>
            </div>
        </form>
    </div>
@endsection
