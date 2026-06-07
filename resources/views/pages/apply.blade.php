@extends('layouts.app')

@section('title', 'Ön Kayıt / Başvuru')
@section('meta_description', 'Akademi Plus ön kayıt formu. Program seçin, bilgilerinizi bırakın, danışmanlarımız sizi arasın.')

@section('content')
@include('partials.page-header', [
    'eyebrow' => 'Ön Kayıt',
    'title' => 'Başvurunu oluştur',
    'subtitle' => 'Formu doldur, danışmanlarımız en kısa sürede seninle iletişime geçsin. Ön kayıt ücretsizdir ve bağlayıcı değildir.',
])

<div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-5">
        <div class="lg:col-span-2">
            <h2 class="font-display text-xl font-bold text-slate-900">Neden ön kayıt?</h2>
            <ul class="mt-5 space-y-4 text-sm">
                @foreach ([
                    ['Ücretsiz danışmanlık', 'Hedefine en uygun programı birlikte belirleriz.'],
                    ['Kontenjan önceliği', 'Erken başvuruda sınırlı kontenjanlarda öncelik kazanırsın.'],
                    ['Seviye tespiti', 'İstersen ücretsiz seviye tespit sınavına davet ederiz.'],
                ] as $item)
                    <li class="flex gap-3">
                        <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand-100 text-brand-700">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 011.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-900">{{ $item[0] }}</p>
                            <p class="text-slate-600">{{ $item[1] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-3">
            <div class="rounded-2xl bg-white p-7 shadow-lg ring-1 ring-slate-100 sm:p-9">
                @livewire('application-form', ['program' => $selected])
            </div>
        </div>
    </div>
</div>
@endsection
