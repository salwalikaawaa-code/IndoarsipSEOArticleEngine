<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImageSuggestion extends Model
{
    protected $fillable = ['title', 'image_path', 'image_name', 'alt_text', 'notes'];
}
