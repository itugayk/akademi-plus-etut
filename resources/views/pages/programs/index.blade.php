@extends('layouts.app')

@section('title', 'Programlar')
@section('meta_description', 'LGS, YKS, birebir ve grup ders programlarımızı keşfedin. Kademe ve sınav hedefinize uygun program seçin.')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'Eğitim Programları',
    'title' => 'Hedefine uygun programı keşfet',
    'subtitle' => 'LGS ve YKS hazırlıktan birebir derslere kadar, her öğrencinin ihtiyacına göre tasarlanmış programlar.',
])

<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    @php
        $levelTitles = ['lgs' => 'LGS Hazırlık', 'yks' => 'YKS Hazırlık', 'birebir' => 'Birebir Ders', 'grup' => 'Grup Dersleri'];
    @endphp

    @foreach ($levelTitles as $level => $heading)
        @if (isset($programs[$level]))
            <div class="mb-14">
                <h2 class="font-display text-2xl font-bold text-slate-900">{{ $heading }}</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($programs[$level] as $program)
                        @include('partials.program-card', ['program' => $program])
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach

    @if ($programs->isEmpty())
        <p class="text-center text-slate-500">Henüz program eklenmemiş.</p>
    @endif
</div>

@include('partials.cta')
@endsection
