@extends('layouts.app')

@section('title', 'Pengumuman — DriveNusa')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Papan Pengumuman</h1>
        <p class="text-sm text-slate-500">Informasi promo, jadwal operasional, dan pemberitahuan penting untuk penyewa.</p>
    </div>

    @if($announcements->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            Belum ada pengumuman aktif saat ini.
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($announcements as $item)
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
                    @if($item->image_url)
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-44 object-cover border-b border-slate-100">
                    @endif
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <x-status-badge :status="$item->category" />
                                <span class="text-xs text-slate-400">{{ optional($item->published_at ?? $item->created_at)->format('d M Y, H:i') }}</span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900 mb-2">{{ $item->title }}</h2>
                            <div class="text-sm text-slate-600 whitespace-pre-line leading-relaxed">{{ $item->content }}</div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $announcements->links() }}
        </div>
    @endif
@endsection
