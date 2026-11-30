@props(['status'])

@php
    $map = [
        'pending' => ['bg-amber-100 text-amber-800 border-amber-200', 'Menunggu Verifikasi'],
        'approved' => ['bg-emerald-100 text-emerald-800 border-emerald-200', 'Disetujui'],
        'verified' => ['bg-emerald-100 text-emerald-800 border-emerald-200', 'Terverifikasi'],
        'rejected' => ['bg-rose-100 text-rose-800 border-rose-200', 'Ditolak'],
        'completed' => ['bg-indigo-100 text-indigo-800 border-indigo-200', 'Selesai'],
        'cancelled' => ['bg-slate-100 text-slate-700 border-slate-200', 'Dibatalkan'],
        'tersedia' => ['bg-emerald-100 text-emerald-800 border-emerald-200', 'Tersedia'],
        'disewa' => ['bg-sky-100 text-sky-800 border-sky-200', 'Sedang Disewa'],
        'maintenance' => ['bg-rose-100 text-rose-800 border-rose-200', 'Perawatan'],
        'info' => ['bg-sky-100 text-sky-800 border-sky-200', 'Informasi'],
        'promo' => ['bg-indigo-100 text-indigo-800 border-indigo-200', 'Promo'],
        'peringatan' => ['bg-rose-100 text-rose-800 border-rose-200', 'Peringatan'],
        'pemeliharaan' => ['bg-amber-100 text-amber-800 border-amber-200', 'Pemeliharaan'],
        'warning' => ['bg-amber-100 text-amber-800 border-amber-200', 'Warning'],
        'critical' => ['bg-rose-100 text-rose-800 border-rose-200', 'Critical'],
    ];
    [$classes, $label] = $map[$status] ?? ['bg-slate-100 text-slate-700 border-slate-200', ucfirst((string) $status)];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border $classes"]) }}>
    {{ $label }}
</span>
