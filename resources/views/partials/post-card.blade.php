<a href="{{ route('blog.show', $post) }}" class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100 transition hover:shadow-xl hover:-translate-y-1">
    <div class="aspect-[16/9] overflow-hidden bg-brand-50">
        <img src="{{ $post->cover_image ? asset('storage/' . $post->cover_image) : 'https://placehold.co/640x360/4f46e5/fff?text=' . urlencode($post->category_label) }}"
             alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
    </div>
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-2 text-xs">
            <span class="rounded-full bg-brand-50 px-2.5 py-0.5 font-semibold text-brand-700">{{ $post->category_label }}</span>
            <span class="text-slate-400">{{ $post->read_minutes }} dk okuma</span>
        </div>
        <h3 class="mt-3 font-display text-base font-bold leading-snug text-slate-900 group-hover:text-brand-700">{{ $post->title }}</h3>
        <p class="mt-2 line-clamp-2 flex-1 text-sm text-slate-600">{{ $post->excerpt }}</p>
        <p class="mt-4 text-xs text-slate-400">{{ optional($post->published_at)->translatedFormat('d F Y') }}</p>
    </div>
</a>
