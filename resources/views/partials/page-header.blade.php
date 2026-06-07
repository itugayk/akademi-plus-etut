<section class="relative overflow-hidden bg-gradient-to-br from-brand-700 to-brand-800">
    <div class="absolute inset-0 bg-grid opacity-20"></div>
    <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-accent-400/20 blur-3xl"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        @isset($eyebrow)
            <span class="text-sm font-semibold uppercase tracking-wider text-accent-400">{{ $eyebrow }}</span>
        @endisset
        <h1 class="mt-2 font-display text-3xl font-extrabold text-white text-balance sm:text-4xl lg:text-5xl">{{ $title }}</h1>
        @isset($subtitle)
            <p class="mt-4 max-w-2xl text-lg text-brand-100">{{ $subtitle }}</p>
        @endisset
    </div>
</section>
