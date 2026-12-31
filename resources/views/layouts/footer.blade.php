@auth
    <footer class="site-footer border-t-[3px] border-ink bg-promo pb-[calc(3.75rem+env(safe-area-inset-bottom,0px))] text-ink md:pb-0" data-scroll-reveal>
        <div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-8 lg:px-8">
            <div class="footer-panel grid border-[3px] border-ink bg-white sm:grid-cols-2 lg:grid-cols-3">
                <section class="p-5 sm:col-span-2 lg:col-span-1 lg:border-r-[3px] lg:border-ink" aria-labelledby="footer-title">
                    <h2 id="footer-title" class="flex items-center gap-2 text-sm font-black uppercase">
                        <span class="grid h-8 w-8 place-items-center border-2 border-ink bg-promo" aria-hidden="true">01</span>
                        Tentang Proyek
                    </h2>
                    <p class="mt-4 max-w-[48ch] text-sm font-semibold leading-6 text-slate-700">Dikembangkan oleh Kelompok 3 Mahasiswa Ilmu Komputer Semester 5 sebagai proyek akhir mata kuliah Kecerdasan Buatan.</p>
                </section>

                <nav class="border-t-[3px] border-ink p-5 sm:border-t-0 sm:border-l-[3px] sm:border-ink lg:border-l-0" aria-label="Navigasi footer">
                    <h2 class="flex items-center gap-2 text-sm font-black uppercase">
                        <span class="grid h-8 w-8 place-items-center border-2 border-ink bg-accent text-white" aria-hidden="true">02</span>
                        Navigasi
                    </h2>
                    <ul class="mt-4 divide-y-2 divide-ink border-y-2 border-ink text-sm font-bold">
                        <li><a href="{{ route('hitung.index') }}" class="footer-link flex min-h-11 items-center justify-between px-2">Periksa Promo <span aria-hidden="true">→</span></a></li>
                        <li><a href="{{ route('riwayat.index') }}" class="footer-link flex min-h-11 items-center justify-between px-2">Riwayat Perhitungan <span aria-hidden="true">→</span></a></li>
                        <li><a href="{{ route('aturan.index') }}" class="footer-link flex min-h-11 items-center justify-between px-2">Metode & Aturan <span aria-hidden="true">→</span></a></li>
                    </ul>
                </nav>

                <section class="border-t-[3px] border-ink p-5 sm:col-span-2 lg:col-span-1 lg:border-l-[3px] lg:border-t-0" aria-labelledby="footer-method">
                    <h2 id="footer-method" class="flex items-center gap-2 text-sm font-black uppercase">
                        <span class="grid h-8 w-8 place-items-center border-2 border-ink bg-accent-soft text-ink" aria-hidden="true">03</span>
                        Metode dan Pengujian
                    </h2>
                    <dl class="mt-4 border-y-2 border-ink text-sm">
                        <div class="flex items-center justify-between gap-3 border-b-2 border-ink py-3">
                            <dt class="font-semibold text-slate-600">Metode</dt>
                            <dd class="text-right font-black">Fuzzy Sugeno nol</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-3">
                            <dt class="font-semibold text-slate-600">Data uji</dt>
                            <dd class="text-right font-black">10 pelanggan</dd>
                        </div>
                    </dl>
                </section>
            </div>
            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t-[3px] border-ink pt-5">
                <a href="#page-top" data-scroll-top
                   class="footer-top-link neo-button inline-flex min-h-11 items-center gap-2 border-[3px] border-ink bg-white px-4 text-sm font-black text-ink">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6"/>
                    </svg>
                    Kembali ke atas
                </a>
                <p class="border-2 border-ink bg-ink px-3 py-2 text-sm font-black text-white">PromoPas · Kelompok 3</p>
            </div>
        </div>
    </footer>
@endauth
