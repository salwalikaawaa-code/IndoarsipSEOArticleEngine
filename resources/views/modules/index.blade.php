<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">{{ $config['title'] }}</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $config['description'] }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                @if ($config['route'] === 'ai-articles')
                    <a href="{{ route('ai-articles.chat') }}" class="rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-bold text-red-700 hover:bg-red-50">
                        ✨ Chat dengan AI
                    </a>
                @endif
                <a href="{{ route($config['route'].'.create') }}" class="rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white hover:bg-red-700">
                    + Tambah Data
                </a>
            </div>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                    <tr>
                        @foreach ($config['fields'] as $field)
                            <th class="px-4 py-3">{{ $field['label'] }}</th>
                        @endforeach
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $item)
                        <tr>
                            @foreach ($config['fields'] as $field)
                                @php($value = $item->{$field['name']})
                                <td class="max-w-xs px-4 py-3 text-gray-700">
                                    @if (($field['type'] ?? '') === 'document' && $item->file_path)
                                        <a href="{{ route('product-knowledge.document', $item->id) }}" class="font-semibold text-red-700 underline">{{ $value }}</a>
                                    @elseif (($field['type'] ?? '') === 'image' && $item->image_path)
                                        <img src="{{ route('image-suggestions.image', $item->id) }}" alt="" loading="lazy" class="h-20 w-28 rounded-lg object-cover">
                                    @elseif (($field['type'] ?? '') === 'image_suggestion')
                                        @if ($item->imageSuggestion?->image_path)
                                            <img src="{{ route('image-suggestions.image', $item->imageSuggestion->id) }}" alt="" loading="lazy" class="h-20 w-28 rounded-lg object-cover">
                                        @else
                                            <span>—</span>
                                        @endif
                                    @elseif (($field['type'] ?? '') === 'url' && $value)
                                        <a href="{{ $value }}" target="_blank" rel="noopener noreferrer" class="break-all font-medium text-red-700 underline">{{ $value }}</a>
                                    @else
                                        <span class="line-clamp-3 whitespace-pre-line">{{ $value ?: '—' }}</span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if (!empty($config['item_action']))
                                        <a href="{{ route($config['item_action']['route'], $item->id) }}" class="font-semibold text-red-700">
                                            {{ $config['item_action']['label'] }}
                                        </a>
                                    @endif
                                    <a href="{{ route($config['route'].'.edit', $item->id) }}" class="font-semibold text-red-700">Edit</a>
                                    <form method="POST" action="{{ route($config['route'].'.destroy', $item->id) }}" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-gray-500 hover:text-red-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($config['fields']) + 1 }}" class="px-4 py-8 text-center text-gray-500">
                                Belum ada data. Klik “Tambah Data” untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $items->links() }}
    </div>
</x-app-layout>
