<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use \Spatie\Translatable\HasTranslations;

    protected $translatable = ['title', 'description'];

    protected $fillable = ['category_id', 'title', 'description', 'image', 'client', 'completion_date'];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'completion_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
