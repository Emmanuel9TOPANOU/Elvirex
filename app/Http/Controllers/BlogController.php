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

        $categoryLabels = [
            'BRANDING' => 'Branding',
            'DIGITAL' => 'Marketing digital',
            'MARKETING' => 'Marketing digital',
            'WEB' => 'Création web',
            'CREATION WEB' => 'Création web',
            'COMMUNICATION' => 'Communication',
            'COMMUNITY' => 'Community management',
            'COMMUNITY MANAGEMENT' => 'Community management',
            'EVENEMENTIEL' => 'Événementiel',
            'ÉVÉNEMENTIEL' => 'Événementiel',
            'FORMATIONS' => 'Formations',
        ];

        $categoryCounts = Article::where('is_published', true)
            ->selectRaw('category, COUNT(*) as articles_count')
            ->groupBy('category')
            ->get()
            ->reduce(function ($counts, $item) use ($categoryLabels) {
                $key = mb_strtoupper(trim($item->category));
                $label = $categoryLabels[$key] ?? mb_convert_case(mb_strtolower($key), MB_CASE_TITLE, 'UTF-8');
                $counts[$label] = ($counts[$label] ?? 0) + $item->articles_count;

                return $counts;
            }, []);

        $relatedArticles = Article::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(5)
            ->get();

        return view('article-detail', compact('article', 'categoryCounts', 'relatedArticles'));
    }
}