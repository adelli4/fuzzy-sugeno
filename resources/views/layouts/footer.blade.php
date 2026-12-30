@auth
    <footer class="site-footer border-t border-white/10 bg-ink pb-[calc(3.75rem+env(safe-area-inset-bottom,0px))] text-white md:pb-0" data-scroll-reveal>
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <div class="grid items-start gap-x-8 gap-y-8 sm:grid-cols-2 sm:gap-y-10 lg:grid-cols-3 lg:gap-x-10">
                <section class="sm:col-span-2 lg:col-span-1" aria-labelledby="footer-title">
                    <h2 id="footer-title" class="flex items-center gap-2 text-sm font-semibold text-white">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0 text-promo" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="9" cy="8" r="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20m2-9a3 3 0 1 0 0-6m1 9a4.5 4.5 0 0 1 3 4.3V20"/>
                        </svg>
                        Tentang Proyek
                    </h2>
                    <p class="mt-2 max-w-[50ch] text-sm leading-6 text-white/75 sm:text-justify">Dikembangkan oleh Kelompok 3 Mahasiswa Ilmu Komputer Semester 5 sebagai proyek akhir mata kuliah Kecerdasan Buatan.</p>
                </section>

                <nav class="lg:pl-8" aria-label="Navigasi footer">
                    <h2 class="flex items-center gap-2 text-sm font-semibold text-white">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0 text-promo" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                        Navigasi
                    </h2>
                    <ul class="mt-2 space-y-1 text-left text-sm text-white/75 lg:space-y-0">
                        <li><a href="{{ route('hitung.index') }}" class="footer-link inline-flex min-h-11 items-center lg:min-h-8">Periksa Promo</a></li>
                        <li><a href="{{ route('riwayat.index') }}" class="footer-link inline-flex min-h-11 items-center lg:min-h-8">Riwayat Perhitungan</a></li>
                        <li><a href="{{ route('aturan.index') }}" class="footer-link inline-flex min-h-11 items-center lg:min-h-8">Metode & Aturan</a></li>
                    </ul>
                </nav>

                <section aria-labelledby="footer-method">
                    <h2 id="footer-method" class="flex items-center gap-2 text-sm font-semibold text-white">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0 text-promo" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="5" y="3" width="14" height="18" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 4h.01m4 0h.01m4 0h.01m-8 4h.01m4 0h.01m4 0h.01"/>
                        </svg>
                        Metode dan Pengujian
                    </h2>
                    <div class="mt-2 space-y-1 text-sm leading-6 text-white/75">
                        <p>Metode: Fuzzy Sugeno orde nol.</p>
                        <p>Data Pengujian: 10 sampel pelanggan.</p>
                    </div>
                </section>
            </div>
            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-4">
                <a href="#page-top" data-scroll-top
                   class="footer-top-link inline-flex min-h-11 items-center gap-2 border border-white/25 px-4 text-sm font-semibold text-white/90">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6"/>
                    </svg>
                    Kembali ke atas
                </a>
                <p class="text-sm text-white/65">PromoPas · Kelompok 3</p>
            </div>
        </div>
    </footer>
@endauth
