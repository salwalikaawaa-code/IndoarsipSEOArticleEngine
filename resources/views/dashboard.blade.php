<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-gray-900">
                Indoarsip <span class="text-red-700">SEO Article Engine</span>
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Platform pengelolaan keyword dan pembuatan artikel SEO.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Welcome Banner --}}
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-red-950 via-red-800 to-red-600 p-8 text-white shadow-xl sm:p-10">
                <div class="pointer-events-none absolute -right-10 -top-16 h-64 w-64 rounded-full bg-red-300 opacity-20 blur-3xl"></div>
                <div class="pointer-events-none absolute bottom-0 right-1/4 h-40 w-40 rounded-full bg-white opacity-10 blur-3xl"></div>

                <div class="relative z-10 max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold tracking-widest text-red-100">
                        <span class="h-2 w-2 rounded-full bg-red-300"></span>
                        DASHBOARD UTAMA
                    </span>

                    <h1 class="mt-6 text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                        Bangun Artikel SEO
                        <span class="block text-red-200">
                            Lebih Cerdas & Terarah
                        </span>
                    </h1>

                    <p class="mt-4 max-w-2xl text-sm leading-7 text-red-100 sm:text-base">
                        Kelola informasi layanan Indoarsip, analisis keyword,
                        pelajari referensi kompetitor, dan siapkan artikel SEO
                        dalam satu platform.
                    </p>

                    <a href="#menu-utama"
                       class="mt-7 inline-flex items-center gap-3 rounded-xl bg-white px-6 py-3 font-bold text-red-800 shadow-lg transition hover:-translate-y-1 hover:bg-red-50">
                        Mulai Sekarang
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="pointer-events-none absolute bottom-5 right-8 hidden text-8xl text-white opacity-20 lg:block">
                    ✦
                </div>
            </section>

            {{-- Ringkasan --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Modul Aplikasi</p>
                            <p class="mt-2 text-3xl font-extrabold text-red-700">06</p>
                            <p class="mt-1 text-xs text-gray-500">Menu utama aktif</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-2xl">▦</div>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Alur Konten</p>
                            <p class="mt-2 text-3xl font-extrabold text-gray-900">03</p>
                            <p class="mt-1 text-xs text-gray-500">Tahapan kerja artikel SEO</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-2xl">☷</div>
                    </div>
                </div>

                <div class="rounded-2xl border border-green-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Status Aplikasi</p>
                            <p class="mt-2 text-3xl font-extrabold text-green-700">Aktif</p>
                            <p class="mt-1 text-xs text-gray-500">Aplikasi siap digunakan</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-2xl text-green-700">✓</div>
                    </div>
                </div>
            </section>

            {{-- Menu Utama --}}
            <section id="menu-utama">
                <div class="mb-5 flex items-center gap-3">
                    <div class="h-11 w-1.5 rounded-full bg-gradient-to-b from-red-700 to-red-400"></div>
                    <div>
                        <h3 class="text-xl font-extrabold text-gray-900">Menu Utama</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Pilih modul untuk memulai pekerjaan.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                    {{-- Product Knowledge --}}
                    <a href="{{ route('product-knowledge.index') }}" class="group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-3xl">📚</div>
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">01</span>
                        </div>
                        <h4 class="mt-5 text-lg font-extrabold text-gray-900">Product Knowledge</h4>
                        <p class="mt-2 min-h-16 text-sm leading-6 text-gray-500">
                            Kelola informasi produk, layanan, manfaat, dan keunggulan Indoarsip.
                        </p>
                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                            <span class="text-xs font-semibold text-gray-400">Database layanan</span>
                            <span class="font-bold text-red-700 transition group-hover:translate-x-1">→</span>
                        </div>
                    </a>
                    {{-- Google Ads Keywords --}}
                    <a href="{{ route('keywords.index') }}" class="group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-3xl">📊</div>
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">02</span>
                        </div>
                        <h4 class="mt-5 text-lg font-extrabold text-gray-900">Google Ads Keywords</h4>
                        <p class="mt-2 min-h-16 text-sm leading-6 text-gray-500">
                            Impor keyword Excel atau CSV, evaluasi performa, dan siapkan pemeringkatan.
                        </p>
                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                            <span class="text-xs font-semibold text-gray-400">Analisis keyword</span>
                            <span class="font-bold text-red-700 transition group-hover:translate-x-1">→</span>
                        </div>
                    </a>
                    {{-- Referensi Artikel --}}
                    <a href="{{ route('article-references.index') }}" class="group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-3xl">🔎</div>
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">03</span>
                        </div>
                        <h4 class="mt-5 text-lg font-extrabold text-gray-900">Referensi Artikel</h4>
                        <p class="mt-2 min-h-16 text-sm leading-6 text-gray-500">
                            Tulis artikel referensi, metadata SEO, dan unggah foto untuk Image Suggestions.
                        </p>
                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                            <span class="text-xs font-semibold text-gray-400">Riset konten</span>
                            <span class="font-bold text-red-700 transition group-hover:translate-x-1">→</span>
                        </div>
                    </a>
                    {{-- AI Article Engine --}}
                    <a href="{{ route('ai-articles.index') }}" class="group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-3xl">✨</div>
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">04</span>
                        </div>
                        <h4 class="mt-5 text-lg font-extrabold text-gray-900">AI Article Engine</h4>
                        <p class="mt-2 min-h-16 text-sm leading-6 text-gray-500">
                            Tanya jawab dengan AI, susun artikel, simpan sebagai draft, lalu teruskan ke SEO Article Editor.
                        </p>
                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                            <span class="text-xs font-semibold text-gray-400">Pembuatan artikel</span>
                            <span class="font-bold text-red-700 transition group-hover:translate-x-1">→</span>
                        </div>
                    </a>
                    {{-- Image Suggestions --}}
                    <a href="{{ route('image-suggestions.index') }}" class="group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-3xl">🖼️</div>
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">05</span>
                        </div>
                        <h4 class="mt-5 text-lg font-extrabold text-gray-900">Image Suggestions</h4>
                        <p class="mt-2 min-h-16 text-sm leading-6 text-gray-500">
                            Simpan foto saja dan pilih foto untuk digunakan pada artikel.
                        </p>
                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                            <span class="text-xs font-semibold text-gray-400">Rekomendasi gambar</span>
                            <span class="font-bold text-red-700 transition group-hover:translate-x-1">→</span>
                        </div>
                    </a>
                    {{-- SEO Article Editor --}}
                    <a href="{{ route('seo-articles.index') }}" class="group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-3xl">📝</div>
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">06</span>
                        </div>
                        <h4 class="mt-5 text-lg font-extrabold text-gray-900">SEO Article Editor</h4>
                        <p class="mt-2 min-h-16 text-sm leading-6 text-gray-500">
                            Lengkapi metadata, konten, dan foto artikel sebelum review.
                        </p>
                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                            <span class="text-xs font-semibold text-gray-400">Optimasi SEO</span>
                            <span class="font-bold text-red-700 transition group-hover:translate-x-1">→</span>
                        </div>
                    </a>
                </div>
            </section>

            {{-- Alur Kerja --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-7">
                    <h3 class="text-xl font-extrabold text-gray-900">Alur Kerja Artikel SEO</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Tahapan yang direncanakan dari persiapan hingga pemeriksaan artikel.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="flex gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-red-100 font-extrabold text-red-700">01</div>
                        <div>
                            <h4 class="font-bold text-gray-900">Persiapan Data</h4>
                            <p class="mt-2 text-sm leading-6 text-gray-500">Data layanan, keyword, dan referensi artikel.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-red-100 font-extrabold text-red-700">02</div>
                        <div>
                            <h4 class="font-bold text-gray-900">Analisis & Penulisan</h4>
                            <p class="mt-2 text-sm leading-6 text-gray-500">Pemeringkatan keyword dan penyusunan konten.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-red-100 font-extrabold text-red-700">03</div>
                        <div>
                            <h4 class="font-bold text-gray-900">Optimasi & Review</h4>
                            <p class="mt-2 text-sm leading-6 text-gray-500">Pemeriksaan SEO, gambar, dan kualitas artikel.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Footer --}}
            <footer class="pb-4 text-center text-xs text-gray-400">
                Indoarsip SEO Article Engine &middot; Platform Pengelolaan Konten
            </footer>

        </div>
    </div>
</x-app-layout> 