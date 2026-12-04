<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Google Ads Keywords</h1>
                <p class="mt-1 text-sm text-gray-500">Daftar keyword untuk analisis dan pemeringkatan.</p>
            </div>
            <a href="{{ route('keywords.create') }}" class="rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white hover:bg-red-700">+ Tambah Keyword</a>
        </div>

        <form action="{{ route('keywords.import') }}" method="POST" enctype="multipart/form-data"
              class="flex flex-wrap items-center gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
            @csrf
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="text-sm text-gray-700">
            <button type="submit" class="rounded-xl bg-gray-900 px-5 py-2 text-sm font-bold text-white hover:bg-gray-700">Import Excel</button>
            @error('file')
                <p class="w-full text-sm font-semibold text-red-600">{{ $message }}</p>
            @enderror
        </form>

        <div class="overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Keyword</th>
                        <th class="px-4 py-3">Volume</th>
                        <th class="px-4 py-3">Competition</th>
                        <th class="px-4 py-3">CPC</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($keywords as $k)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-gray-900">{{ $k->keyword }}</td>
                            <td class="px-4 py-3">{{ $k->search_volume }}</td>
                            <td class="px-4 py-3">{{ $k->competition }}</td>
                            <td class="px-4 py-3">{{ $k->cpc }}</td>
                            <td class="px-4 py-3">{{ $k->status }}</td>
                            <td class="flex gap-3 px-4 py-3">
                                <a href="{{ route('keywords.edit', $k) }}" class="font-semibold text-red-700">Edit</a>
                                <form method="POST" action="{{ route('keywords.destroy', $k) }}" onsubmit="return confirm('Hapus keyword ini?')">
                                    @csrf @method('DELETE')
                                    <button class="font-semibold text-gray-500 hover:text-red-700">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada keyword.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $keywords->links() }}
    </div>
</x-app-layout>