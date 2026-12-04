<x-app-layout>
    @php($prefill = $prefill ?? [])
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">{{ $item ? 'Edit' : 'Tambah' }} {{ $config['title'] }}</h1>
            <p class="mt-1 text-sm text-gray-500">{{ $config['description'] }}</p>
        </div>

        <form method="POST"
              action="{{ $item ? route($config['route'].'.update', $item->id) : route($config['route'].'.store') }}"
              @if (isset($config['upload']) || !empty($config['image_suggestion_field'])) enctype="multipart/form-data" @endif
              class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            @if (!empty($config['input_modes']))
              @php($selectedMode = old('input_mode', $item?->file_path ? 'document' : 'manual'))
              <fieldset class="mb-6">
                  <legend class="text-sm font-semibold text-gray-700">Cara memasukkan Product Knowledge</legend>
                  <div class="mt-3 flex flex-wrap gap-3">
                      @foreach ($config['input_modes'] as $mode)
                          <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700">
                              <input type="radio" name="input_mode" value="{{ $mode['value'] }}"
                                     @checked($selectedMode === $mode['value'])
                                     class="border-gray-300 text-red-600 focus:ring-red-500">
                              {{ $mode['label'] }}
                          </label>
                      @endforeach
                  </div>
                  @error('input_mode')
                      <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                  @enderror
                  <p class="mt-2 text-xs text-gray-500">Pilih isi data sendiri, atau unggah dokumen saja. Untuk unggah file, nama data dibuat otomatis dari nama file.</p>
              </fieldset>
            @endif

            <div class="space-y-5">
              @foreach ($config['fields'] as $field)
                  @php($value = old($field['name'], $item ? $item->{$field['name']} : ($prefill[$field['name']] ?? ($field['default'] ?? ''))))
                  <div @if (!empty($field['mode'])) data-input-mode="{{ $field['mode'] }}" @endif
                       @if (!empty($field['mode']) && $selectedMode !== $field['mode']) hidden @endif>
                      <label for="{{ $field['name'] }}" class="text-sm font-semibold text-gray-700">
                          {{ $field['label'] }} @if (!empty($field['required'])) <span class="text-red-600">*</span> @endif
                      </label>
                        @if (($field['type'] ?? '') === 'image')
                            @if ($item?->image_path)
                                <img src="{{ route('image-suggestions.image', $item->id) }}" alt=""
                                     class="mt-2 h-40 rounded-xl object-cover">
                            @endif
                            <input id="{{ $field['name'] }}" type="file" name="{{ $field['name'] }}" accept="image/jpeg,image/png,image/gif,image/webp"
                                   @if (!empty($field['required']) && !$item?->image_path) required @endif
                                   class="mt-2 block w-full text-sm text-gray-700">
                            <p class="mt-1 text-xs text-gray-500">Pilih gambar JPG, PNG, GIF, atau WEBP dari komputer (maksimal 5 MB).</p>
                        @elseif (($field['type'] ?? '') === 'image_suggestion')
                            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                <label class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border border-gray-200 p-2">
                                    <input type="radio" name="{{ $field['name'] }}" value="" @checked(!$value)
                                           class="border-gray-300 text-red-600 focus:ring-red-500">
                                    <span class="text-xs text-gray-600">Tanpa foto</span>
                                </label>
                                @foreach ($imageSuggestions as $imageSuggestion)
                                    <label class="flex cursor-pointer flex-col items-center gap-2 rounded-xl border border-gray-200 p-2">
                                        <input type="radio" name="{{ $field['name'] }}" value="{{ $imageSuggestion->id }}"
                                               @checked((string) $value === (string) $imageSuggestion->id)
                                               class="border-gray-300 text-red-600 focus:ring-red-500">
                                        <img src="{{ route('image-suggestions.image', $imageSuggestion->id) }}" alt=""
                                             class="h-24 w-full rounded-lg object-cover">
                                        <span class="text-xs text-gray-600">Foto {{ $loop->iteration }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <label for="image_upload" class="mt-4 block text-sm font-semibold text-gray-700">Atau unggah foto baru</label>
                            <input id="image_upload" type="file" name="image_upload" accept="image/jpeg,image/png,image/gif,image/webp"
                                   class="mt-2 block w-full text-sm text-gray-700">
                            <p class="mt-1 text-xs text-gray-500">JPG, PNG, GIF, atau WEBP; maksimal 5 MB.</p>
                            @error('image_upload')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        @elseif (($field['type'] ?? '') === 'document')
                            @if ($item?->file_name)
                                <p class="mt-2 text-sm text-gray-600">
                                    Dokumen saat ini:
                                    <a href="{{ route('product-knowledge.document', $item->id) }}" class="font-semibold text-red-700 underline">{{ $item->file_name }}</a>
                                </p>
                            @endif
                            <input id="document" type="file" name="document" accept=".pdf,.doc,.docx"
                                   @if (!$item?->file_path) data-required-when-visible @endif
                                   class="mt-2 block w-full text-sm text-gray-700">
                            <p class="mt-1 text-xs text-gray-500">PDF, DOC, atau DOCX, maksimal 10 MB. File disimpan sebagai dokumen Product Knowledge.</p>
                            @error('document')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        @elseif (($field['type'] ?? '') === 'textarea')
                            <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="5"
                                      @if (!empty($field['required'])) data-required-when-visible @endif
                                      class="mt-1 w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500">{{ $value }}</textarea>
                        @else
                            <input id="{{ $field['name'] }}" type="{{ $field['type'] ?? 'text' }}" name="{{ $field['name'] }}"
                                   value="{{ $value }}" @if (!empty($field['required'])) data-required-when-visible @endif
                                   class="mt-1 w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500">
                        @endif
                        @error($field['name'])
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>

                @if (!empty($prefill['ai_article_id']))
                    <input type="hidden" name="ai_article_id" value="{{ $prefill['ai_article_id'] }}">
                @endif

            <div class="mt-6 flex gap-3">
                <button type="submit" class="rounded-xl bg-red-600 px-6 py-3 text-sm font-bold text-white hover:bg-red-700">Simpan</button>
                <a href="{{ route($config['route'].'.index') }}" class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
    @if (!empty($config['input_modes']))
        <script>
            const updateInputModeFields = () => {
                const selectedMode = document.querySelector('input[name="input_mode"]:checked')?.value;

                document.querySelectorAll('[data-input-mode]').forEach((group) => {
                    const isVisible = group.dataset.inputMode === selectedMode;
                    group.hidden = !isVisible;
                    group.querySelectorAll('[data-required-when-visible]').forEach((field) => {
                        field.required = isVisible;
                    });
                });
            };

            document.querySelectorAll('input[name="input_mode"]').forEach((radio) => {
                radio.addEventListener('change', updateInputModeFields);
            });
            updateInputModeFields();
        </script>
    @endif
    @if (isset($imageSuggestions))
        <script>
            const imageSelections = document.querySelectorAll('input[name="image_suggestion_id"]');
            const imageUpload = document.querySelector('input[name="image_upload"]');

            imageUpload?.addEventListener('change', () => {
                if (imageUpload.files.length > 0) {
                    imageSelections.forEach((selection) => {
                        selection.checked = selection.value === '';
                    });
                }
            });
            imageSelections.forEach((selection) => selection.addEventListener('change', () => {
                if (selection.checked && selection.value) {
                    imageUpload.value = '';
                }
            }));
        </script>
    @endif
</x-app-layout>
