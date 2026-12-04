<x-app-layout>
    <div class="mx-auto max-w-3xl py-10">
        <div class="rounded-2xl border border-gray-200 bg-white p-10 text-center shadow-sm">
            <span class="inline-block rounded-full bg-green-50 px-4 py-1 text-xs font-bold uppercase tracking-widest text-green-700">Menu Aktif</span>
            <h1 class="mt-5 text-3xl font-extrabold text-gray-900">{{ $title }}</h1>
            <p class="mt-3 text-sm leading-6 text-gray-500">Halaman modul ini sudah aktif dan dapat dibuka. Fitur pengelolaan khusus modul akan tersedia pada pengembangan berikutnya.</p>
            <a href="{{ route('dashboard') }}" class="mt-7 inline-block rounded-xl bg-red-600 px-6 py-3 text-sm font-bold text-white hover:bg-red-700">&larr; Kembali ke Dashboard</a>
        </div>
    </div>
</x-app-layout>