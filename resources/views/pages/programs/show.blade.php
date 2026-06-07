@extends('layouts.app')

@section('title', $program->name)
@section('meta_description', $program->summary)

@push('head')
@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $program->name,
        'description' => $program->summary,
        'provider' => [
            '@type' => 'EducationalOrganization',
            'name' => 'Akademi Plus Etüt Merkezi',
            'sameAs' => url('/'),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@include('partials.page-header', [
    'eyebrow' => $program->level_label,
    'title' => $program->name,
    'subtitle' => $program->subtitle,
])

<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid gap-12 lg:grid-cols-3">
        {{-- Main --}}
        <div class="lg:col-span-2">
            <div class="prose prose-slate max-w-none">
                <h2 class="font-display text-2xl font-bold text-slate-900">Program Hakkında</h2>
                @foreach (explode("\n", $program->description) as $para)
                    @if (trim($para) !== '')
                        <p class="leading-relaxed text-slate-600">{{ $para }}</p>
                    @endif
                @endforeach
            </div>

            @if (!empty($program->subjects))
                <div class="mt-10">
                    <h3 class="font-display text-lg font-bold text-slate-900">Kapsanan Dersler</h3>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($program->subjects as $subject)
                            <span class="rounded-xl bg-brand-50 px-4 py-2 text-sm font-medium text-brand-700">{{ $subject }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="lg:col-span-1">
            <div class="sticky top-24 rounded-2xl bg-white p-7 shadow-lg ring-1 ring-slate-100">
                @if ($program->price)
                    <p class="text-sm text-slate-500">Program ücreti</p>
                    <p class="font-display text-3xl font-extrabold text-slate-900">{{ number_format($program->price, 0, ',', '.') }} ₺</p>
                @endif
                <dl class="mt-6 space-y-4 text-sm">
                    @if ($program->duration)
                        <div class="flex items-center justify-between"><dt class="text-slate-500">Süre</dt><dd class="font-semibold text-slate-900">{{ $program->duration }}</dd></div>
                    @endif
                    @if ($program->schedule)
                        <div class="flex items-center justify-between"><dt class="text-slate-500">Gün / Saat</dt><dd class="font-semibold text-slate-900">{{ $program->schedule }}</dd></div>
                    @endif
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500">Kontenjan</dt>
                        <dd class="font-semibold {{ $program->available_seats > 0 ? 'text-emerald-600' : 'text-rose-500' }}">
                            {{ $program->available_seats > 0 ? $program->available_seats . ' kişilik yer' : 'Doldu' }}
                        </dd>
                    </div>
                </dl>
                <a href="{{ route('apply', ['program' => $program->slug]) }}"
                   class="mt-7 block rounded-xl bg-accent-500 px-6 py-3.5 text-center font-semibold text-white shadow-lg shadow-accent-500/30 transition hover:bg-accent-600">
                    Bu Programa Ön Kayıt
                </a>
                <a href="{{ route('contact') }}" class="mt-3 block text-center text-sm font-medium text-brand-600 hover:text-brand-700">Soru sor / bilgi al</a>
            </div>
        </div>
    </div>

    {{-- Related --}}
    @if ($related->isNotEmpty())
        <div class="mt-20">
            <h2 class="font-display text-2xl font-bold text-slate-900">Diğer Programlar</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $program)
                    @include('partials.program-card', ['program' => $program])
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
