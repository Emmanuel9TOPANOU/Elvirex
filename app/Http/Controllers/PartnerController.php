<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    /**
     * Affiche la liste de toutes les émissions (Page Elvirex TV)
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Récupère toutes les émissions de la table de manière ordonnée
        $emissions = Partner::latest()->get();
        
        // Renvoie vers la vue principale avec la liste des émissions
        return view('espace-pubs', compact('emissions')); 
    }

    /**
     * Affiche les détails d'une émission spécifique
     *
     * @param  string  $slug
     * @return \Illuminate\View\View
     */
    public function details(string $slug): View
    {
        // Récupère l'émission par son slug ou renvoie une erreur 404 si introuvable
        $emission = Partner::where('slug', $slug)->firstOrFail();
        
        // Renvoie vers la vue de visionnage / détails de l'émission
        return view('partner-details', compact('emission'));
    }
}