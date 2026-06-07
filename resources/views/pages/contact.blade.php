@extends('layouts.app')

@section('title', 'İletişim')
@section('meta_description', 'Akademi Plus Etüt Merkezi ile iletişime geçin. Adres, telefon ve deneme sınavı takvimi.')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'İletişim',
    'title' => 'Bize ulaşın',
    'subtitle' => 'Sorularınız için bizi arayın ya da ön kayıt formunu doldurun; size dönelim.',
])

<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-2">
        <div>
            <h2 class="font-display text-2xl font-bold text-slate-900">İletişim Bilgileri</h2>
            <div class="mt-6 space-y-5">
                @php
                    $contacts = [
                        ['title' => 'Adres', 'value' => 'Atatürk Cad. No:42, Kadıköy / İstanbul'],
                        ['title' => 'Telefon', 'value' => '0216 555 00 00'],
                        ['title' => 'E-posta', 'value' => 'info@akademiplus.com'],
                        ['title' => 'Çalışma Saatleri', 'value' => 'Hafta içi 09:00–20:00 · Cumartesi 09:00–17:00'],
                    ];
                @endphp
                @foreach ($contacts as $c)
                    <div class="flex gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $c['title'] }}</p>
                            <p class="text-sm text-slate-600">{{ $c['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('apply') }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-accent-500 px-6 py-3.5 font-semibold text-white shadow-lg shadow-accent-500/30 transition hover:bg-accent-600">
                Ön Kayıt Formuna Git
            </a>
        </div>

        <div>
            <h2 class="font-display text-2xl font-bold text-slate-900">Yaklaşan Deneme Sınavları</h2>
            <div class="mt-6 space-y-4">
                @forelse ($exams as $exam)
                    <div class="flex gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                        <div class="flex w-16 flex-col items-center justify-center rounded-xl bg-brand-600 py-2 text-center text-white">
                            <span class="font-display text-xl font-bold">{{ $exam->held_at->format('d') }}</span>
                            <span class="text-xs uppercase">{{ $exam->held_at->translatedFormat('M') }}</span>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900">{{ $exam->title }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $exam->held_at->translatedFormat('d F Y, H:i') }}</p>
                            <p class="text-sm text-slate-500">{{ $exam->location }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Planlanmış deneme sınavı bulunmuyor.</p>
                @endforelse
            </div>

            <div class="mt-8 overflow-hidden rounded-2xl shadow-sm ring-1 ring-slate-100">
                <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=29.02%2C40.98%2C29.04%2C40.99&layer=mapnik"
                        class="h-64 w-full" style="border:0" loading="lazy" title="Konum"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
