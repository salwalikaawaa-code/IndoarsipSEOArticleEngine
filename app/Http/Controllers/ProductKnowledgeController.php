<?php

namespace App\Http\Controllers;

use App\Models\ProductKnowledge;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductKnowledgeController extends ModuleCrudController
{
    protected function module(): array
    {
        return [
            'title' => 'Product Knowledge',
            'description' => 'Kelola informasi produk, layanan, manfaat, dan keyword.',
            'route' => 'product-knowledge',
            'model' => ProductKnowledge::class,
            'success_create' => 'Data layanan berhasil disimpan.',
            'success_update' => 'Data layanan berhasil diperbarui.',
            'success_delete' => 'Data layanan berhasil dihapus.',
            'input_modes' => [
                ['value' => 'manual', 'label' => 'Isi Manual'],
                ['value' => 'document', 'label' => 'Unggah File'],
            ],
            'upload' => [
                'field' => 'document',
                'path_column' => 'file_path',
                'name_column' => 'file_name',
                'directory' => 'product-knowledge',
                'mode_field' => 'input_mode',
                'document_mode' => 'document',
                'manual_fields' => ['nama_layanan', 'deskripsi', 'manfaat', 'keywords'],
                'generated_field' => 'nama_layanan',
            ],
            'fields' => [
                ['name' => 'nama_layanan', 'label' => 'Nama Layanan', 'required' => true, 'mode' => 'manual'],
                ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true, 'mode' => 'manual'],
                ['name' => 'manfaat', 'label' => 'Manfaat', 'type' => 'textarea', 'mode' => 'manual'],
                ['name' => 'keywords', 'label' => 'Keywords', 'type' => 'textarea', 'mode' => 'manual'],
                ['name' => 'file_name', 'label' => 'File Product Knowledge', 'type' => 'document', 'mode' => 'document'],
            ],
            'rules' => [
                'input_mode' => ['required', 'in:manual,document'],
                'nama_layanan' => ['nullable', 'required_if:input_mode,manual', 'string', 'max:255'],
                'deskripsi' => ['nullable', 'required_if:input_mode,manual', 'string'],
                'manfaat' => ['nullable', 'string'],
                'keywords' => ['nullable', 'string'],
                'document' => ['nullable', 'required_if:input_mode,document', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            ],
        ];
    }

    public function download(string $id): StreamedResponse
    {
        $productKnowledge = ProductKnowledge::query()->findOrFail($id);

        abort_unless($productKnowledge->file_path && Storage::disk('local')->exists($productKnowledge->file_path), 404);

        return Storage::disk('local')->download(
            $productKnowledge->file_path,
            $productKnowledge->file_name
        );
    }
}
