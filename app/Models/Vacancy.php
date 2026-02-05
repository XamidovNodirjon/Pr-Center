<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use \Spatie\Translatable\HasTranslations;

    public $translatable = ['title', 'description'];

    protected $fillable = [
        'slug',
        'title',
        'description',
        'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'is_active' => 'boolean',
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
    //
}
