<div>
    @if ($submitted)
        <div class="rounded-2xl bg-emerald-50 p-8 text-center ring-1 ring-emerald-200">
            <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-500 text-white">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="mt-5 font-display text-xl font-bold text-slate-900">Başvurun alındı! 🎉</h3>
            <p class="mt-2 text-slate-600">Teşekkürler. Danışmanlarımız en kısa sürede seninle iletişime geçecek.</p>
            <button wire:click="$set('submitted', false)" class="mt-6 rounded-xl bg-brand-600 px-6 py-3 font-semibold text-white transition hover:bg-brand-700">
                Yeni Başvuru Yap
            </button>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700">İlgilendiğin Program</label>
                <select wire:model="program_id" class="mt-1.5 w-full rounded-xl border-slate-200 text-slate-900 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="">Program seçin (opsiyonel)</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->name }}</option>
                    @endforeach
                </select>
                @error('program_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Öğrenci Adı Soyadı <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="student_name" class="mt-1.5 w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Öğrencinin adı">
                    @error('student_name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Sınıf Düzeyi</label>
                    <input type="text" wire:model="student_grade" class="mt-1.5 w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="ör: 8. Sınıf">
                    @error('student_grade') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Veli Adı Soyadı</label>
                    <input type="text" wire:model="parent_name" class="mt-1.5 w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Veli adı">
                    @error('parent_name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Telefon <span class="text-rose-500">*</span></label>
                    <input type="tel" wire:model="phone" class="mt-1.5 w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="05XX XXX XX XX">
                    @error('phone') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">E-posta</label>
                <input type="email" wire:model="email" class="mt-1.5 w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="ornek@eposta.com">
                @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Mesajınız</label>
                <textarea wire:model="message" rows="3" class="mt-1.5 w-full rounded-xl border-slate-200 shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Eklemek istedikleriniz..."></textarea>
                @error('message') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-accent-500 px-6 py-3.5 font-semibold text-white shadow-lg shadow-accent-500/30 transition hover:bg-accent-600 disabled:opacity-60"
                    wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">Başvuruyu Gönder</span>
                <span wire:loading wire:target="submit">Gönderiliyor...</span>
            </button>
            <p class="text-center text-xs text-slate-400">Bilgileriniz yalnızca sizinle iletişim kurmak için kullanılır.</p>
        </form>
    @endif
</div>
