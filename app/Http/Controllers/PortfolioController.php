<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        // Récupère tous les projets pour les envoyer à la vue portfolio.blade.php
        $projects = Project::latest()->get();
        return view('portfolio', compact('projects'));
    }
}