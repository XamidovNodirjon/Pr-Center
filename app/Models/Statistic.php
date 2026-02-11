<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Statistic extends Model
{
    use HasFactory;

    use \Spatie\Translatable\HasTranslations;

    public $translatable = ['title', 'description'];

    protected $fillable = [
        'title',
        'description',
        'value',
        'icon',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];

    // protected $casts = [];
    //
}
