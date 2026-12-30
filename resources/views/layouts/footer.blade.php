@auth
    <footer class="border-t border-line bg-white pb-[calc(3.75rem+env(safe-area-inset-bottom,0px))] md:pb-0" data-scroll-reveal>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <div class="grid items-start gap-x-8 gap-y-6 sm:grid-cols-2 sm:gap-y-8 lg:grid-cols-3 lg:gap-x-6">
                <section class="sm:col-span-2 lg:col-span-1" aria-labelledby="footer-title">
                    <h2 id="footer-title" class="text-sm font-semibold">Tentang Proyek</h2>
                    <p class="mt-2 max-w-[50ch] text-sm leading-6 text-slate-600">Dikembangkan oleh Kelompok 3 Mahasiswa Ilmu Komputer Semester 5 sebagai proyek akhir mata kuliah Kecerdasan Buatan.</p>
                </section>

                <nav aria-label="Navigasi footer">
                    <h2 class="text-sm font-semibold">Navigasi</h2>
                    <ul class="mt-2 space-y-1 text-sm text-slate-600 lg:space-y-0">
                        <li><a href="{{ route('hitung.index') }}" class="footer-link inline-flex min-h-11 items-center lg:min-h-8">Periksa Promo</a></li>
                        <li><a href="{{ route('riwayat.index') }}" class="footer-link inline-flex min-h-11 items-center lg:min-h-8">Riwayat Perhitungan</a></li>
                        <li><a href="{{ route('aturan.index') }}" class="footer-link inline-flex min-h-11 items-center lg:min-h-8">Metode & Aturan</a></li>
                    </ul>
                </nav>

                <section aria-labelledby="footer-method">
                    <h2 id="footer-method" class="text-sm font-semibold">Metode dan Pengujian</h2>
                    <div class="mt-2 space-y-1 text-sm leading-6 text-slate-600">
                        <p>Metode: Fuzzy Sugeno orde nol.</p>
                        <p>Data Pengujian: 10 sampel pelanggan.</p>
                    </div>
                </section>
            </div>
            <div class="mt-6 flex justify-start border-t border-line pt-3">
                <a href="#page-top" data-scroll-top
                   class="footer-top-link inline-flex min-h-11 items-center gap-2 border border-line px-4 text-sm font-semibold text-slate-700 focus-visible:outline-accent">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6"/>
                    </svg>
                    Kembali ke atas
                </a>
            </div>
        </div>
    </footer>
@endauth
