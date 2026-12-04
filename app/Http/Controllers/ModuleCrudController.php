<?php

namespace App\Http\Controllers;

use App\Models\ImageSuggestion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

abstract class ModuleCrudController extends Controller
{
    abstract protected function module(): array;

    protected function afterStore(Model $item): void {}

    protected function afterUpdate(Model $item): void {}

    public function index(): View
    {
        $config = $this->module();
        $model = $config['model'];

        return view('modules.index', [
            'config' => $config,
            'items' => $model::query()
                ->with($config['with'] ?? [])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        $config = $this->module();
        $data = ['config' => $config, 'item' => null];

        if (! empty($config['image_suggestion_field'])) {
            $data['imageSuggestions'] = ImageSuggestion::query()->latest()->get();
        }

        return view('modules.form', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $config = $this->module();
        $model = $config['model'];
        $validated = $request->validate($config['rules']);
        $this->resolveImageSuggestion($request, $validated, $config);
        $upload = $config['upload'] ?? null;
        $mode = $upload && isset($upload['mode_field']) ? ($validated[$upload['mode_field']] ?? null) : null;

        if ($upload && $request->hasFile($upload['field'])) {
            $file = $validated[$upload['field']];
            unset($validated[$upload['field']]);
            $validated[$upload['path_column']] = $this->storeUpload($file, $upload['directory'], $upload['disk'] ?? 'local');
            $validated[$upload['name_column']] = $file->getClientOriginalName();
            if (isset($upload['title_column'])) {
                $validated[$upload['title_column']] = $upload['title_value'];
            }

            if (isset($upload['mode_field']) && $mode === $upload['document_mode']) {
                foreach ($upload['manual_fields'] as $field) {
                    unset($validated[$field]);
                }

                $validated[$upload['generated_field']] = $this->titleFromFilename($file->getClientOriginalName());
            }
        }

        if ($upload && isset($upload['mode_field'])) {
            unset($validated[$upload['mode_field']]);
        }

        $item = $model::create($validated);
        $this->afterStore($item);

        return redirect()->route($config['route'].'.index')->with('success', $config['success_create']);
    }

    public function edit(string $id): View
    {
        $config = $this->module();
        $model = $config['model'];

        return view('modules.form', [
            'config' => $config,
            'item' => $model::query()->with($config['with'] ?? [])->findOrFail($id),
            ...(! empty($config['image_suggestion_field'])
                ? ['imageSuggestions' => ImageSuggestion::query()->latest()->get()]
                : []),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $config = $this->module();
        $model = $config['model'];
        $item = $model::query()->findOrFail($id);
        $upload = $config['upload'] ?? null;
        $rules = $config['rules'];

        if ($upload) {
            if (isset($upload['mode_field'])) {
                foreach ($rules as $field => $fieldRules) {
                    $rules[$field] = array_values(array_filter(
                        $fieldRules,
                        function ($rule) use ($upload, $item, $request) {
                            if (! is_string($rule)) {
                                return true;
                            }

                            if (str_starts_with($rule, 'required_without:')) {
                                return false;
                            }

                            $documentRequired = 'required_if:'.$upload['mode_field'].','.$upload['document_mode'];

                            return ! (
                                str_starts_with($rule, $documentRequired)
                                && $item->{$upload['path_column']}
                                && ! $request->hasFile($upload['field'])
                            );
                        }
                    ));
                }
            } elseif ($item->{$upload['path_column']} && ! $request->hasFile($upload['field'])) {
                $rules[$upload['field']] = array_values(array_filter(
                    $rules[$upload['field']],
                    fn ($rule) => $rule !== 'required'
                ));
            }
        }

        $validated = $request->validate($rules);
        $this->resolveImageSuggestion($request, $validated, $config);
        $mode = $upload && isset($upload['mode_field']) ? ($validated[$upload['mode_field']] ?? null) : null;

        if ($upload && isset($upload['mode_field'])) {
            unset($validated[$upload['mode_field']]);
        }

        if ($upload && $request->hasFile($upload['field'])) {
            $file = $validated[$upload['field']];
            unset($validated[$upload['field']]);
            $previousPath = $item->{$upload['path_column']};
            $validated[$upload['path_column']] = $this->storeUpload($file, $upload['directory'], $upload['disk'] ?? 'local');
            $validated[$upload['name_column']] = $file->getClientOriginalName();
            if (isset($upload['title_column'])) {
                $validated[$upload['title_column']] = $upload['title_value'];
            }

            if (isset($upload['mode_field']) && $mode === $upload['document_mode']) {
                foreach ($upload['manual_fields'] as $field) {
                    unset($validated[$field]);
                }

                $validated[$upload['generated_field']] = $this->titleFromFilename($file->getClientOriginalName());
            }

            $item->update($validated);

            $disk = Storage::disk($upload['disk'] ?? 'local');
            if ($previousPath && $disk->exists($previousPath) && ! $disk->delete($previousPath)) {
                Log::warning('Unable to remove replaced uploaded file.', [
                    'path' => $previousPath,
                    'record_id' => $item->getKey(),
                ]);
            }
        } else {
            if ($upload) {
                unset($validated[$upload['field']]);

                if (isset($upload['mode_field']) && $mode === $upload['document_mode']) {
                    foreach ($upload['manual_fields'] as $field) {
                        unset($validated[$field]);
                    }
                }
            }

            $item->update($validated);
        }

        $this->afterUpdate($item);

        return redirect()->route($config['route'].'.index')->with('success', $config['success_update']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $config = $this->module();
        $model = $config['model'];
        $item = $model::query()->findOrFail($id);
        $item->delete();

        $upload = $config['upload'] ?? null;
        $disk = $upload ? Storage::disk($upload['disk'] ?? 'local') : null;
        if ($upload && $item->{$upload['path_column']} && $disk->exists($item->{$upload['path_column']}) && ! $disk->delete($item->{$upload['path_column']})) {
            Log::warning('Unable to remove deleted uploaded file.', [
                'path' => $item->{$upload['path_column']},
                'record_id' => $item->getKey(),
            ]);
        }

        return redirect()->route($config['route'].'.index')->with('success', $config['success_delete']);
    }

    private function storeUpload(UploadedFile $file, string $directory, string $disk): string
    {
        $path = $file->store($directory, $disk);

        if (! $path) {
            throw new RuntimeException('Dokumen gagal disimpan. Silakan coba lagi.');
        }

        return $path;
    }

    private function titleFromFilename(string $filename): string
    {
        $title = pathinfo($filename, PATHINFO_FILENAME);
        $title = preg_replace('/[_-]+/', ' ', $title) ?? $title;
        $title = trim($title);

        return mb_substr($title !== '' ? $title : $filename, 0, 255);
    }

    private function resolveImageSuggestion(Request $request, array &$validated, array $config): void
    {
        if (empty($config['image_suggestion_field'])) {
            return;
        }

        $field = $config['image_suggestion_field'];

        if ($request->hasFile('image_upload')) {
            $file = $validated['image_upload'];
            $path = $this->storeUpload($file, 'image-suggestions', 'local');
            $imageSuggestion = ImageSuggestion::query()->create([
                'title' => 'Foto',
                'image_path' => $path,
                'image_name' => $file->getClientOriginalName(),
            ]);
            $validated[$field] = $imageSuggestion->id;
        }

        unset($validated['image_upload']);
    }
}
