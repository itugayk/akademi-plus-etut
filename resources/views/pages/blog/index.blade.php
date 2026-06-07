@extends('layouts.app')

@section('title', 'Blog & Sınav Rehberi')
@section('meta_description', 'Sınav rehberi, çalışma teknikleri, motivasyon ve veli köşesi yazıları.')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'Blog',
    'title' => 'Sınav Rehberi & İpuçları',
    'subtitle' => 'Çalışma teknikleri, motivasyon önerileri ve velilere özel rehber yazıları.',
])

<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    @if ($posts->isNotEmpty())
        <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @endforeach
        </div>
        <div class="mt-12">{{ $posts->links() }}</div>
    @else
        <p class="text-center text-slate-500">Henüz blog yazısı eklenmemiş.</p>
    @endif
</div>
@endsection
