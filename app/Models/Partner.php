<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    /**
     * Liaison explicite avec la nouvelle table Elvirex TV.
     *
     * @var string
     */
    protected $table = 'emissions';

    /**
     * Les attributs qui sont autorisés en assignation de masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name', 
        'image', 
        'images', 
        'category', 
        'description', 
        'stats_users',        // Utilisé pour stocker la durée ou les vues
        'stats_experience',   // Utilisé pour stocker la date de diffusion
        'reach',              // Champ où est envoyé le lien YouTube depuis le formulaire
        'experience', 
        'slug', 
        'is_active'
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
    ];
}