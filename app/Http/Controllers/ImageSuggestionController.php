<?php

namespace App\Http\Controllers;

use App\Models\ImageSuggestion;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImageSuggestionController extends ModuleCrudController
{
    protected function module(): array
    {
        return [
            'title' => 'Image Suggestions',
            'description' => 'Simpan dan pilih foto untuk artikel.',
            'route' => 'image-suggestions',
            'model' => ImageSuggestion::class,
            'success_create' => 'Rekomendasi gambar berhasil disimpan.',
            'success_update' => 'Rekomendasi gambar berhasil diperbarui.',
            'success_delete' => 'Rekomendasi gambar berhasil dihapus.',
            'upload' => [
                'field' => 'image',
                'path_column' => 'image_path',
                'name_column' => 'image_name',
                'title_column' => 'title',
                'title_value' => 'Foto',
                'directory' => 'image-suggestions',
            ],
            'fields' => [
                ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'required' => true],
            ],
            'rules' => [
                'image' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            ],
        ];
    }

    public function image(string $id): StreamedResponse
    {
        $imageSuggestion = ImageSuggestion::query()->findOrFail($id);

        abort_unless($imageSuggestion->image_path && Storage::disk('local')->exists($imageSuggestion->image_path), 404);

        return Storage::disk('local')->response($imageSuggestion->image_path, $imageSuggestion->image_name);
    }
}
