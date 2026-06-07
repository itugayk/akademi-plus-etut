@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt)

@push('head')
@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => $post->excerpt,
        'author' => ['@type' => 'Person', 'name' => $post->author ?? 'Akademi Plus'],
        'datePublished' => optional($post->published_at)->toIso8601String(),
        'publisher' => ['@type' => 'Organization', 'name' => 'Akademi Plus Etüt Merkezi'],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<article class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 hover:text-brand-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/></svg>
        Tüm yazılar
    </a>

    <div class="mt-6 flex items-center gap-2 text-xs">
        <span class="rounded-full bg-brand-50 px-3 py-1 font-semibold text-brand-700">{{ $post->category_label }}</span>
        <span class="text-slate-400">{{ $post->read_minutes }} dk okuma · {{ optional($post->published_at)->translatedFormat('d F Y') }}</span>
    </div>

    <h1 class="mt-4 font-display text-3xl font-extrabold leading-tight text-slate-900 sm:text-4xl">{{ $post->title }}</h1>
    @if ($post->author)
        <p class="mt-4 text-sm text-slate-500">Yazar: <span class="font-medium text-slate-700">{{ $post->author }}</span></p>
    @endif

    @if ($post->cover_image)
        <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}" class="mt-8 aspect-[16/9] w-full rounded-2xl object-cover">
    @endif

    <div class="prose prose-slate mt-8 max-w-none prose-headings:font-display">
        @if ($post->excerpt)
            <p class="text-lg font-medium text-slate-700">{{ $post->excerpt }}</p>
        @endif
        @foreach (explode("\n", $post->body) as $para)
            @if (trim($para) !== '')
                <p class="leading-relaxed text-slate-600">{{ $para }}</p>
            @endif
        @endforeach
    </div>
</article>

@if ($related->isNotEmpty())
    <div class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <h2 class="font-display text-2xl font-bold text-slate-900">İlgili Yazılar</h2>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($related as $post)
                @include('partials.post-card', ['post' => $post])
            @endforeach
        </div>
    </div>
@endif
@endsection
