<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;
    use \Spatie\Translatable\HasTranslations;

    public $translatable = ['position', 'department', 'address', 'reception_days', 'biography'];

    protected $fillable = [
        'type',
        'full_name',
        'image',
        'phone',
        'email',
        'website',
        'position',
        'department',
        'address',
        'reception_days',
        'biography',
        'sort_order',
    ];

    protected $casts = [
        'position' => 'array',
        'department' => 'array',
        'address' => 'array',
        'reception_days' => 'array',
        'biography' => 'array',
    ];
}
