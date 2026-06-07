@extends('layouts.app')

@section('title', 'Eğitmenler')
@section('meta_description', 'Akademi Plus eğitmen kadrosu — alanında uzman, deneyimli öğretmenlerimizle tanışın.')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'Kadromuz',
    'title' => 'Alanında uzman eğitmenler',
    'subtitle' => 'Deneyimli, öğrenci odaklı ve hedefe kilitlenmiş bir eğitmen kadrosuyla yanınızdayız.',
])

<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    @if ($instructors->isNotEmpty())
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($instructors as $instructor)
                <div class="group flex gap-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 transition hover:shadow-xl">
                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl ring-4 ring-brand-50">
                        <img src="{{ $instructor->photo ? asset('storage/' . $instructor->photo) : 'https://ui-avatars.com/api/?background=4f46e5&color=fff&size=128&name=' . urlencode($instructor->name) }}"
                             alt="{{ $instructor->name }}" class="h-full w-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-display text-lg font-bold text-slate-900">{{ $instructor->name }}</h3>
                        <p class="text-sm font-medium text-brand-600">{{ $instructor->title }}</p>
                        @if ($instructor->branch)
                            <span class="mt-2 inline-block rounded-full bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-600">{{ $instructor->branch }}</span>
                        @endif
                        @if ($instructor->bio)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $instructor->bio }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-slate-500">Henüz eğitmen eklenmemiş.</p>
    @endif
</div>

@include('partials.cta')
@endsection
