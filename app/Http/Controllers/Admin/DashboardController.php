<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Project;
use App\Models\Partner;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Récupération des statistiques réelles depuis la base de données
        $articlesCount = Article::count();
        $projectsCount = Project::count();
        $partnersCount = Partner::count();

        // Envoi des données à la vue admin.index
        return view('admin.index', compact('articlesCount', 'projectsCount', 'partnersCount'));
    }
}