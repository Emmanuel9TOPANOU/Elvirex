<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Les champs que l'on peut remplir via le dashboard
    protected $fillable = [
        'title',
        'slug',
        'category',
        'author',
        'image',
        'images',
        'excerpt',
        'content',
        'is_published' // Pour mettre en brouillon ou publier
    ];

    protected $casts = [
        'images' => 'array',
    ];
}