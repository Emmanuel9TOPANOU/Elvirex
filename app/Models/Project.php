<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'category', 
        'image', 
        'images',
        'site_links',
        'client', 
        'description', 
        'results', 
        'tags',
        'features',
        'started_at',
        'duration',
    ];

    protected $casts = [
        'images' => 'array',
        'site_links' => 'array',
        'features' => 'array',
        'started_at' => 'date',
    ];
}