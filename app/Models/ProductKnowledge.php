<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductKnowledge extends Model
{
    protected $table = 'product_knowledge';

    protected $fillable = [
        'nama_layanan',
        'deskripsi',
        'manfaat',
        'keywords',
        'file_path',
        'file_name',
    ];
}
