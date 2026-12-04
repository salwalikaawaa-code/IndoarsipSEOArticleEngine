<x-app-layout>
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-5 text-2xl font-extrabold text-gray-900">Edit Keyword</h1>
        <form method="POST" action="{{ route('keywords.update', $keyword) }}" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            @method('PUT')
            @include('keywords._form')
        </form>
    </div>
</x-app-layout>