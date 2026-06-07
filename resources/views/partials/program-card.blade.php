@php $accent = $program->color === 'accent'; @endphp
<a href="{{ route('programs.show', $program) }}"
   class="group relative flex flex-col overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 transition hover:shadow-xl hover:-translate-y-1">
    <div class="flex items-start justify-between">
        <span class="grid h-12 w-12 place-items-center rounded-xl {{ $accent ? 'bg-accent-100 text-accent-600' : 'bg-brand-100 text-brand-600' }} transition group-hover:scale-110">
            <x-dynamic-component :component="$program->icon" class="h-6 w-6" />
        </span>
        <span class="rounded-full {{ $accent ? 'bg-accent-50 text-accent-700' : 'bg-brand-50 text-brand-700' }} px-3 py-1 text-xs font-semibold">{{ $program->level_label }}</span>
    </div>
    <h3 class="mt-5 font-display text-lg font-bold text-slate-900 group-hover:text-brand-700">{{ $program->name }}</h3>
    <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $program->summary }}</p>
    <div class="mt-4 space-y-1.5 text-xs text-slate-500">
        @if ($program->duration)
            <p class="flex items-center gap-1.5"><svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> {{ $program->duration }}</p>
        @endif
        <p class="flex items-center gap-1.5">
            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4z"/></svg>
            @if ($program->available_seats > 0)
                <span class="font-medium text-emerald-600">{{ $program->available_seats }} kontenjan</span>
            @else
                <span class="font-medium text-rose-500">Kontenjan doldu</span>
            @endif
        </p>
    </div>
    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
        @if ($program->price)
            <span class="font-display font-bold text-slate-900">{{ number_format($program->price, 0, ',', '.') }} ₺</span>
        @else
            <span class="text-sm font-medium text-slate-500">Bilgi al</span>
        @endif
        <span class="inline-flex items-center gap-1 text-sm font-semibold {{ $accent ? 'text-accent-600' : 'text-brand-600' }}">
            Detay
            <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </span>
    </div>
</a>
