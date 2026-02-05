<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    use \Spatie\Translatable\HasTranslations;

    public $translatable = ['name'];

    protected $fillable = ['name', 'slug', 'image'];

    protected $casts = [
        'name' => 'array',
    ];
}
