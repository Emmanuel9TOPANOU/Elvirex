<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Affiche la liste de tous les articles du blog.
     */
    public function index()
    {
        // On récupère uniquement les articles publiés, triés du plus récent au plus ancien
        $articles = Article::where('is_published', true)
                            ->latest()
                            ->get();

        // On retourne la vue 'blog.blade.php' avec les articles
        return view('blog', compact('articles'));
    }

    /**
     * Affiche le détail d'un article spécifique via son slug.
     */
    public function show($slug)
    {
        // On cherche l'article qui correspond au slug dans l'URL
        // Si l'article n'existe pas, Laravel renverra une erreur 404
        $article = Article::where('slug', $slug)
                          ->where('is_published', true)
                          ->firstOrFail();

        // On retourne la vue 'article-detail.blade.php'
        return view('article-detail', compact('article'));
    }
}