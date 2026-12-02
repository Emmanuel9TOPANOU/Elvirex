<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\BlogController;
use App\Models\Article;
use App\Models\Project;

// Contrôleurs Admin
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\PartnerAdminController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| Routes Publiques (Front-End)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $projects = Project::latest()->take(3)->get();
    $articles = Article::where('is_published', true)->latest()->take(3)->get();

    return view('welcome', compact('projects', 'articles'));
})->name('home');
Route::get('/services', function () { return view('services'); })->name('services');
Route::get('/a-propos', function () { return view('a-propos'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');

// --- PORTFOLIO ---
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{project}', [PortfolioController::class, 'show'])->name('portfolio.show');

// --- BLOG ---
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// --- ESPACE PUBS / PARTENAIRES ---
Route::get('/espace-pubs', [PartnerController::class, 'index'])->name('partners.list');
Route::get('/details-partner/{slug}', [PartnerController::class, 'details'])->name('partner.details');

/*
|--------------------------------------------------------------------------
| Routes Administration (Dashboard)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Une seule route pour le dashboard, nommée 'index'
    Route::get('/dashboard', function () { 
        return view('admin.index'); 
    })->name('index');

    // Route pour le tableau de bord dynamique
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.index');

    // Gestion des Ressources
    Route::resource('blog', ArticleController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('partners', PartnerAdminController::class);

    // Profil Utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';