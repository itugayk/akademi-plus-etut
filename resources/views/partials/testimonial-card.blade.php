<div class="flex h-full flex-col rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-100">
    <div class="flex gap-1 text-accent-400">
        @for ($i = 0; $i < $t->rating; $i++)
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.36 4.18a1 1 0 00.95.69h4.4c.97 0 1.37 1.24.59 1.81l-3.56 2.59a1 1 0 00-.36 1.12l1.36 4.18c.3.92-.76 1.69-1.54 1.12l-3.56-2.59a1 1 0 00-1.18 0l-3.56 2.59c-.78.57-1.84-.2-1.54-1.12l1.36-4.18a1 1 0 00-.36-1.12L1.4 9.61c-.78-.57-.38-1.81.59-1.81h4.4a1 1 0 00.95-.69L9.05 2.93z"/></svg>
        @endfor
    </div>
    <p class="mt-4 flex-1 leading-relaxed text-slate-700">"{{ $t->content }}"</p>
    <div class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">
        <div class="grid h-11 w-11 place-items-center rounded-full bg-brand-600 font-display font-bold text-white">{{ mb_substr($t->name, 0, 1) }}</div>
        <div>
            <p class="font-semibold text-slate-900">{{ $t->name }}</p>
            <p class="text-xs text-slate-500">{{ $t->detail ?: $t->role_label }}</p>
        </div>
    </div>
</div>
