@extends('layouts.app')

@section('title', 'Hedefine Bir Adım Daha Yakın')

@push('head')
@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => 'Akademi Plus Etüt Merkezi',
        'description' => 'LGS ve YKS hazırlık, birebir ve grup dersleri, ödev takibi ve deneme sınavları.',
        'url' => url('/'),
        'logo' => url('/favicon.ico'),
        'telephone' => '+90 216 555 00 00',
        'email' => 'info@akademiplus.com',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Atatürk Cad. No:42',
            'addressLocality' => 'Kadıköy',
            'addressRegion' => 'İstanbul',
            'addressCountry' => 'TR',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
{{-- HERO --}}
<section class="relative overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800">
    <div class="absolute inset-0 bg-grid opacity-20"></div>
    <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-accent-400/20 blur-3xl"></div>
    <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-brand-400/30 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:py-28 lg:px-8">
        <div class="text-center lg:text-left">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-medium text-white ring-1 ring-white/20">
                <span class="h-2 w-2 rounded-full bg-accent-400 animate-pulse"></span>
                2026 Yaz Dönemi Ön Kayıtları Başladı
            </span>
            <h1 class="mt-6 font-display text-4xl font-extrabold leading-tight text-white text-balance sm:text-5xl lg:text-6xl">
                Hedefine bir adım <span class="text-accent-400">daha yakın</span>
            </h1>
            <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-brand-100 lg:mx-0">
                LGS ve YKS yolculuğunda küçük gruplar, birebir ilgi, düzenli deneme sınavları ve ödev takibiyle yanındayız. Başarı bir tesadüf değil, doğru planın sonucudur.
            </p>
            <div class="mt-8 flex flex-col items-center gap-3 sm:flex-row lg:justify-start">
                <a href="{{ route('apply') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-accent-500 px-7 py-3.5 font-semibold text-white shadow-xl shadow-accent-900/30 transition hover:bg-accent-400 hover:-translate-y-0.5 sm:w-auto">
                    Hemen Ön Kayıt Yap
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('programs.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white/10 px-7 py-3.5 font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/20 sm:w-auto">
                    Programları İncele
                </a>
            </div>
            <div class="mt-10 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm text-brand-100 lg:justify-start">
                <span class="flex items-center gap-2"><svg class="h-5 w-5 text-accent-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg> Küçük gruplar</span>
                <span class="flex items-center gap-2"><svg class="h-5 w-5 text-accent-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg> Birebir koçluk</span>
                <span class="flex items-center gap-2"><svg class="h-5 w-5 text-accent-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg> Haftalık denemeler</span>
            </div>
        </div>

        {{-- Hero visual / card --}}
        <div class="relative mx-auto w-full max-w-md lg:max-w-none">
            <div class="animate-float rounded-3xl bg-white/10 p-2 ring-1 ring-white/20 backdrop-blur">
                <div class="rounded-2xl bg-white p-6 shadow-2xl">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-lg font-bold text-slate-900">Gelişim Karnesi</h3>
                        <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">Bu Hafta</span>
                    </div>
                    <div class="mt-5 space-y-4">
                        @foreach (['Matematik' => 86, 'Fen Bilimleri' => 92, 'Türkçe' => 78] as $subject => $score)
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-700">{{ $subject }}</span>
                                    <span class="font-semibold text-slate-900">%{{ $score }}</span>
                                </div>
                                <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-accent-500" style="width: {{ $score }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 flex items-center gap-3 rounded-xl bg-accent-50 p-4">
                        <div class="grid h-11 w-11 place-items-center rounded-full bg-accent-500 text-white">🎯</div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Deneme ortalaması yükseliyor!</p>
                            <p class="text-xs text-slate-500">Son 3 denemede +12 net artış</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PROGRAMS --}}
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center">
        <span class="text-sm font-semibold uppercase tracking-wider text-brand-600">Programlarımız</span>
        <h2 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl">Sana uygun programı seç</h2>
        <p class="mt-4 text-slate-600">Kademe ve sınav hedefine göre tasarlanmış, kontenjanı sınırlı programlar.</p>
    </div>

    <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($featuredPrograms as $program)
            @include('partials.program-card', ['program' => $program])
        @endforeach
    </div>
</section>

{{-- WHY US --}}
<section class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-semibold uppercase tracking-wider text-accent-600">Neden Akademi Plus?</span>
            <h2 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl">Başarıyı tesadüfe bırakmıyoruz</h2>
        </div>
        <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @php
                $features = [
                    ['icon' => '👥', 'title' => 'Küçük Gruplar', 'desc' => 'Maksimum verim için sınıf mevcudu sınırlı; her öğrenciye birebir ilgi.'],
                    ['icon' => '📊', 'title' => 'Ölçme & Değerlendirme', 'desc' => 'Düzenli deneme sınavları ve detaylı net analiziyle gelişimi izleriz.'],
                    ['icon' => '📚', 'title' => 'Ödev Takibi', 'desc' => 'Her öğrencinin ödev ve çalışma planı sistematik olarak takip edilir.'],
                    ['icon' => '🎯', 'title' => 'Birebir Koçluk', 'desc' => 'Motivasyon ve hedef koçluğuyla öğrenciyi sürecin merkezine alırız.'],
                ];
            @endphp
            @foreach ($features as $f)
                <div class="group rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-100 transition hover:shadow-xl hover:-translate-y-1">
                    <div class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-3xl transition group-hover:bg-brand-600 group-hover:scale-110">{{ $f['icon'] }}</div>
                    <h3 class="mt-5 font-display text-lg font-bold text-slate-900">{{ $f['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- STATS COUNTER --}}
@if ($stats->isNotEmpty())
<section class="bg-brand-700 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 lg:grid-cols-4"
             x-data="{ shown: false }" x-intersect.once="shown = true">
            @foreach ($stats as $stat)
                <div class="text-center">
                    <div class="font-display text-4xl font-extrabold text-white sm:text-5xl"
                         x-data="{ n: 0, target: {{ $stat->value }} }"
                         x-effect="if (shown) { let step = Math.ceil(target / 40); let t = setInterval(() => { n += step; if (n >= target) { n = target; clearInterval(t); } }, 30); }">
                        <span x-text="n.toLocaleString('tr-TR')">0</span><span class="text-accent-400">{{ $stat->suffix }}</span>
                    </div>
                    <p class="mt-2 text-sm font-medium text-brand-100">{{ $stat->label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- INSTRUCTORS --}}
@if ($instructors->isNotEmpty())
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="flex flex-col items-end justify-between gap-4 sm:flex-row">
        <div class="max-w-2xl">
            <span class="text-sm font-semibold uppercase tracking-wider text-brand-600">Kadromuz</span>
            <h2 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl">Alanında uzman eğitmenler</h2>
        </div>
        <a href="{{ route('instructors') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Tüm eğitmenler →</a>
    </div>
    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($instructors as $instructor)
            @include('partials.instructor-card', ['instructor' => $instructor])
        @endforeach
    </div>
</section>
@endif

{{-- TESTIMONIALS --}}
@if ($testimonials->isNotEmpty())
<section class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-semibold uppercase tracking-wider text-accent-600">Yorumlar</span>
            <h2 class="mt-2 font-display text-3xl font-bold text-slate-900 sm:text-4xl">Öğrenci ve velilerimiz ne diyor?</h2>
        </div>
        <div class="mt-14 grid gap-6 lg:grid-cols-3">
            @foreach ($testimonials as $t)
                @include('partials.testimonial-card', ['t' => $t])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- EXAMS + BLOG --}}
<section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="grid gap-12 lg:grid-cols-3">
        {{-- Upcoming exams --}}
        <div class="lg:col-span-1">
            <h2 class="font-display text-2xl font-bold text-slate-900">Yaklaşan Denemeler</h2>
            <p class="mt-2 text-sm text-slate-600">Deneme sınavı takvimimiz</p>
            <div class="mt-6 space-y-4">
                @forelse ($exams as $exam)
                    <div class="flex gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100">
                        <div class="flex w-16 flex-col items-center justify-center rounded-xl bg-brand-50 py-2 text-center">
                            <span class="font-display text-xl font-bold text-brand-700">{{ $exam->held_at->format('d') }}</span>
                            <span class="text-xs font-medium uppercase text-brand-500">{{ $exam->held_at->translatedFormat('M') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-slate-900">{{ $exam->title }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $exam->held_at->format('H:i') }} · {{ $exam->location }}</p>
                            <span class="mt-2 inline-block rounded-full bg-accent-50 px-2.5 py-0.5 text-xs font-semibold text-accent-700">{{ \App\Models\ExamSchedule::TYPES[$exam->exam_type] ?? $exam->exam_type }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Yaklaşan deneme sınavı bulunmuyor.</p>
                @endforelse
            </div>
        </div>

        {{-- Blog preview --}}
        <div class="lg:col-span-2">
            <div class="flex items-end justify-between">
                <div>
                    <h2 class="font-display text-2xl font-bold text-slate-900">Sınav Rehberi & Blog</h2>
                    <p class="mt-2 text-sm text-slate-600">Çalışma teknikleri, motivasyon ve veli rehberi</p>
                </div>
                <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Tümü →</a>
            </div>
            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                @foreach ($posts as $post)
                    @include('partials.post-card', ['post' => $post])
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- FINAL CTA --}}
@include('partials.cta')
@endsection
