<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{

    use \Spatie\Translatable\HasTranslations;

    public $translatable = ['title', 'content'];

    protected $fillable = [
        'image',
        'title',
        'content',
        'published_at',
    ];

    protected $casts = [
        'title' => 'array',
        'content' => 'array',
        'published_at' => 'datetime',
    ];

    //
}
