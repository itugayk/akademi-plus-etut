@php
    $links = [
        ['route' => 'home', 'label' => 'Ana Sayfa'],
        ['route' => 'programs.index', 'label' => 'Programlar'],
        ['route' => 'instructors', 'label' => 'Eğitmenler'],
        ['route' => 'success', 'label' => 'Başarılarımız'],
        ['route' => 'blog.index', 'label' => 'Blog'],
        ['route' => 'contact', 'label' => 'İletişim'],
    ];
@endphp
<header x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 20"
        :class="scrolled ? 'bg-white/95 shadow-md backdrop-blur' : 'bg-white/80 backdrop-blur'"
        class="sticky top-0 z-50 border-b border-slate-100 transition-all">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-600 font-display text-lg font-extrabold text-white shadow-lg shadow-brand-600/30">A+</span>
            <span class="font-display text-lg font-bold tracking-tight text-slate-900">Akademi <span class="text-brand-600">Plus</span></span>
        </a>

        <div class="hidden items-center gap-1 lg:flex">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   class="rounded-lg px-3.5 py-2 text-sm font-medium transition {{ request()->routeIs($link['route']) ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-brand-700 hover:bg-slate-50' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <div class="hidden lg:block">
            <a href="{{ route('apply') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-accent-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-accent-500/30 transition hover:bg-accent-600 hover:-translate-y-0.5">
                Ön Kayıt
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        <button @click="open = !open" class="lg:hidden rounded-lg p-2 text-slate-700 hover:bg-slate-100" aria-label="Menü">
            <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </nav>

    <div x-show="open" x-cloak x-collapse class="border-t border-slate-100 lg:hidden">
        <div class="space-y-1 px-4 py-3">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   class="block rounded-lg px-3 py-2.5 text-base font-medium {{ request()->routeIs($link['route']) ? 'text-brand-700 bg-brand-50' : 'text-slate-700 hover:bg-slate-50' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('apply') }}" class="mt-2 block rounded-xl bg-accent-500 px-4 py-3 text-center text-base font-semibold text-white">Ön Kayıt Yap</a>
        </div>
    </div>
</header>
