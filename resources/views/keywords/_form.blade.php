@csrf
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="text-sm font-semibold text-gray-700">Keyword</label>
        <input type="text" name="keyword" value="{{ old('keyword', $keyword->keyword ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500">
        @error('keyword')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="text-sm font-semibold text-gray-700">Search Volume</label>
        <input type="number" name="search_volume" value="{{ old('search_volume', $keyword->search_volume ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500">
        @error('search_volume')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="text-sm font-semibold text-gray-700">Competition</label>
        <input type="text" name="competition" value="{{ old('competition', $keyword->competition ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500">
    </div>
    <div>
        <label class="text-sm font-semibold text-gray-700">CPC</label>
        <input type="number" step="0.01" name="cpc" value="{{ old('cpc', $keyword->cpc ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500">
    </div>
    @isset($keyword)
    <div>
        <label class="text-sm font-semibold text-gray-700">Status</label>
        <input type="text" name="status" value="{{ old('status', $keyword->status) }}" class="mt-1 w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500">
    </div>
    @endisset
</div>
<div class="mt-6 flex gap-3">
    <button class="rounded-xl bg-red-600 px-6 py-3 text-sm font-bold text-white hover:bg-red-700">Simpan</button>
    <a href="{{ route('keywords.index') }}" class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
</div>