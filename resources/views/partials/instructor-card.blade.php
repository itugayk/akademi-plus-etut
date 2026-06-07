<div class="group rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-slate-100 transition hover:shadow-xl hover:-translate-y-1">
    <div class="mx-auto h-24 w-24 overflow-hidden rounded-full ring-4 ring-brand-50">
        <img src="{{ $instructor->photo ? asset('storage/' . $instructor->photo) : 'https://ui-avatars.com/api/?background=4f46e5&color=fff&size=128&name=' . urlencode($instructor->name) }}"
             alt="{{ $instructor->name }}" class="h-full w-full object-cover transition group-hover:scale-105">
    </div>
    <h3 class="mt-4 font-display text-lg font-bold text-slate-900">{{ $instructor->name }}</h3>
    <p class="text-sm font-medium text-brand-600">{{ $instructor->title }}</p>
    @if ($instructor->branch)
        <span class="mt-3 inline-block rounded-full bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-600">{{ $instructor->branch }}</span>
    @endif
    @if ($instructor->experience_years)
        <p class="mt-3 text-xs text-slate-500">{{ $instructor->experience_years }} yıl deneyim</p>
    @endif
</div>
