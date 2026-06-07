<footer class="mt-24 bg-slate-900 text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-4">
            <div class="md:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-600 font-display text-lg font-extrabold text-white">A+</span>
                    <span class="font-display text-lg font-bold text-white">Akademi Plus</span>
                </a>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">
                    LGS &amp; YKS hazırlık, birebir ve grup dersleri. Hedefine bir adım daha yakın.
                </p>
            </div>

            <div>
                <h4 class="font-display text-sm font-semibold uppercase tracking-wider text-white">Programlar</h4>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('programs.index') }}" class="hover:text-accent-400">LGS Hazırlık</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-accent-400">YKS Hazırlık</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-accent-400">Birebir Ders</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-accent-400">Grup Dersleri</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-display text-sm font-semibold uppercase tracking-wider text-white">Kurumsal</h4>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('instructors') }}" class="hover:text-accent-400">Eğitmenler</a></li>
                    <li><a href="{{ route('success') }}" class="hover:text-accent-400">Başarılarımız</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-accent-400">Blog</a></li>
                    <li><a href="{{ route('apply') }}" class="hover:text-accent-400">Ön Kayıt</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-display text-sm font-semibold uppercase tracking-wider text-white">İletişim</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li class="flex items-start gap-2"><svg class="mt-0.5 h-4 w-4 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> Atatürk Cad. No:42, Kadıköy / İstanbul</li>
                    <li class="flex items-center gap-2"><svg class="h-4 w-4 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg> 0216 555 00 00</li>
                    <li class="flex items-center gap-2"><svg class="h-4 w-4 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg> info@akademiplus.com</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-slate-800 pt-6 text-sm text-slate-500 sm:flex-row">
            <p>&copy; {{ date('Y') }} Akademi Plus Etüt Merkezi. Tüm hakları saklıdır.</p>
            <p>Hedefine bir adım daha yakın 🎯</p>
        </div>
    </div>
</footer>
