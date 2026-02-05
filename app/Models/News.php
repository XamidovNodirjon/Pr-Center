<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{

    use \Spatie\Translatable\HasTranslations;

    public $translatable = ['title', 'content'];

    protected $fillable = [
        'image',
        'title',
        'content',
        'published_at',
        'is_main',
        'views_count',
    ];

    protected $casts = [
        'title' => 'array',
        'content' => 'array',
        'published_at' => 'datetime',
        'is_main' => 'boolean',
    ];

}
