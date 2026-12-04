<x-app-layout>
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-5 text-2xl font-extrabold text-gray-900">Tambah Keyword</h1>
        <form method="POST" action="{{ route('keywords.store') }}" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            @include('keywords._form')
        </form>
    </div>
</x-app-layout>