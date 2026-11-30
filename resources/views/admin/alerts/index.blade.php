@extends('layouts.app')

@section('title', 'Pemantauan & Alert Sistem — Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pemantauan &amp; Alert Notification Sistem</h1>
            <p class="text-sm text-slate-500">Mendeteksi gangguan database, storage, exception aplikasi, dan menampilkan alert secara real-time.</p>
        </div>
        @if($health['active_alerts']->isNotEmpty())
            <form method="POST" action="{{ route('admin.alerts.resolveAll') }}">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                    Selesaikan Semua Alert Aktif
                </button>
            </form>
        @endif
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-8">
        {{-- Health Checks --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 mb-4">Pemeriksaan Kesehatan Aplikasi (Live Health Check)</h2>
            <div class="space-y-3">
                @foreach($health['checks'] as $check)
                    <div class="p-4 rounded-xl border {{ $check['ok'] ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50' }} flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-sm text-slate-900">{{ $check['label'] }}</p>
                            <p class="text-xs text-slate-600">{{ $check['detail'] }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $check['ok'] ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-600 text-white' }}">
                            {{ $check['ok'] ? 'OK' : 'BERMASALAH' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Simulate Alert Tool for Demo --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 mb-1">Simulasi Alert Gangguan</h2>
            <p class="text-xs text-slate-500 mb-4">Gunakan form ini untuk menguji tampilan alert saat aplikasi dianggap bermasalah.</p>
            <form method="POST" action="{{ route('admin.alerts.test') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Level Alert</label>
                    <select name="level" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                        <option value="critical">Critical (Kritis)</option>
                        <option value="warning">Warning (Peringatan)</option>
                        <option value="info">Info</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Gangguan</label>
                    <input type="text" name="title" value="Gangguan Koneksi Gateway / Server" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pesan Alert</label>
                    <textarea name="message" rows="2" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">Terdeteksi latensi tinggi atau kegagalan layanan eksternal pada sistem rental.</textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">
                    Picu Alert Sekarang
                </button>
            </form>
        </div>
    </div>

    {{-- Alert Logs Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900">Riwayat Alert Sistem</h2>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Level</th>
                    <th class="px-5 py-3.5">Judul &amp; Pesan</th>
                    <th class="px-5 py-3.5">Sumber</th>
                    <th class="px-5 py-3.5">Waktu</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($alerts as $alert)
                    <tr>
                        <td class="px-5 py-4"><x-status-badge :status="$alert->level" /></td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-900">{{ $alert->title }}</p>
                            <p class="text-xs text-slate-600">{{ $alert->message }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs font-mono text-slate-500">{{ $alert->source }}</td>
                        <td class="px-5 py-4 text-xs text-slate-500">{{ $alert->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-5 py-4">
                            @if($alert->is_resolved)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Resolved</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Aktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            @if(!$alert->is_resolved)
                                <form method="POST" action="{{ route('admin.alerts.resolve', $alert) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">Tandai Selesai</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada catatan alert sistem.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $alerts->links() }}</div>
@endsection
