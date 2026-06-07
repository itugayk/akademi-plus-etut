@extends('layouts.app')

@section('title', 'Başarılarımız')
@section('meta_description', 'Akademi Plus başarı rakamları ve öğrenci/veli yorumları. Hedeflerine ulaşan öğrencilerimizle gurur duyuyoruz.')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'Başarılarımız',
    'title' => 'Rakamlarla Akademi Plus',
    'subtitle' => 'Öğrencilerimizin emeği, eğitmenlerimizin tecrübesiyle birleşince başarı kaçınılmaz oluyor.',
])

<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    @if ($stats->isNotEmpty())
        <div class="grid grid-cols-2 gap-6 lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="rounded-2xl bg-gradient-to-br from-brand-50 to-white p-7 text-center ring-1 ring-brand-100">
                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-brand-600 text-white">
                        <x-dynamic-component :component="$stat->icon" class="h-6 w-6" />
                    </div>
                    <p class="mt-4 font-display text-4xl font-extrabold text-slate-900">{{ number_format($stat->value, 0, ',', '.') }}<span class="text-accent-500">{{ $stat->suffix }}</span></p>
                    <p class="mt-1 text-sm font-medium text-slate-600">{{ $stat->label }}</p>
                </div>
            @endforeach
        </div>
    @endif

    @if ($testimonials->isNotEmpty())
        <div class="mt-20">
            <h2 class="text-center font-display text-3xl font-bold text-slate-900">Öğrenci &amp; Veli Yorumları</h2>
            <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($testimonials as $t)
                    @include('partials.testimonial-card', ['t' => $t])
                @endforeach
            </div>
        </div>
    @endif
</div>

@include('partials.cta')
@endsection
