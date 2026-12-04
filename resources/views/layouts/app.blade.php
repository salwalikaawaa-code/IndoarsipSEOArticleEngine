<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Indoarsip SEO Article Engine</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100 text-gray-800">
    <div class="min-h-screen">

        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-gray-950 text-white lg:flex">

            <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-600 text-xl font-extrabold shadow-lg">
                    I
                </div>
                <div>
                    <p class="text-base font-extrabold">Indoarsip</p>
                    <p class="text-xs text-gray-400">SEO Article Engine</p>
                </div>
            </div>

            <div class="px-4 pt-7">
                <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">
                    Menu Utama
                </p>

                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-red-600 font-semibold text-white shadow-lg shadow-red-950/30' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <span>▦</span> Dashboard
                    </a>

                    <a href="{{ route('product-knowledge.index') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('product-knowledge.*') ? 'bg-red-600 font-semibold text-white shadow-lg shadow-red-950/30' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <span>▤</span> Product Knowledge
                    </a>

                    <a href="{{ route('keywords.index') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('keywords.*') ? 'bg-red-600 font-semibold text-white shadow-lg shadow-red-950/30' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <span>▥</span> Google Ads Keywords
                    </a>

                    <a href="{{ route('article-references.index') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->is('modul/referensi-artikel') ? 'bg-red-600 font-semibold text-white shadow-lg shadow-red-950/30' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <span>⌕</span> Referensi Artikel
                    </a>

                    <a href="{{ route('ai-articles.index') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->is('modul/ai-article') ? 'bg-red-600 font-semibold text-white shadow-lg shadow-red-950/30' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <span>✦</span> AI Article Engine
                    </a>

                    <a href="{{ route('image-suggestions.index') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->is('modul/image-suggestions') ? 'bg-red-600 font-semibold text-white shadow-lg shadow-red-950/30' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <span>▧</span> Image Suggestions
                    </a>

                    <a href="{{ route('seo-articles.index') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->is('modul/seo-editor') ? 'bg-red-600 font-semibold text-white shadow-lg shadow-red-950/30' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <span>▣</span> SEO Article Editor
                    </a>

                </nav>
            </div>

            <div class="mt-auto border-t border-white/10 p-5">
                <p class="text-xs leading-5 text-gray-400">
                    Platform pengelolaan konten untuk mendukung pekerjaan SEO Indoarsip.
                </p>

                <a href="{{ route('profile.edit') }}"
                   class="mt-4 block rounded-lg px-3 py-2 text-sm text-gray-300 hover:bg-white/10">
                    ⚙ Pengaturan Profil
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-300 transition hover:bg-red-500/10">
                        ↪ Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="min-h-screen lg:ml-64">

            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 flex min-h-20 items-center justify-between border-b border-gray-200 bg-white px-5 shadow-sm sm:px-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-red-600">
                        Workspace
                    </p>
                    <p class="mt-1 text-sm font-bold text-gray-900">
                        Indoarsip SEO Article Engine
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-bold text-gray-900">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-gray-500">Pengguna</p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 font-bold text-red-700">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            {{-- Optional Page Heading --}}
            @isset($header)
                <div class="border-b border-gray-200 bg-white px-5 py-5 sm:px-8">
                    {{ $header }}
                </div>
            @endisset

            {{-- Page Content --}}
            <main class="p-5 sm:p-8">
                @if (session('success'))
                    <div class="mx-auto mb-5 max-w-7xl rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">
                        {{ session('success') }}
                    </div>
                @endif
                {{ $slot }}
            </main>

        </div>
    </div>
</body>
</html>