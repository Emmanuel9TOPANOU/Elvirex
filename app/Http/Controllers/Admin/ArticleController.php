<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ArticleController extends Controller
{
    /**
     * Liste tous les articles dans le dashboard.
     */
   public function index()
{
    // Au lieu de Article::all() ou Article::get()
    $articles = Article::latest()->paginate(10); 

    return view('admin.blog.index', compact('articles'));
}
    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        return view('admin.blog.create');
    }

    /**
     * Enregistre un nouvel article en base de données.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required',
            'images' => 'required|array|min:1',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'excerpt' => 'required|max:500',
            'content' => 'required',
        ]);

        $baseData = $request->except('images');
        $baseData['author'] = auth()->user()->name ?? 'Elvirex';
        $baseData['is_published'] = true; // On publie par défaut

        $createdCount = 0;

        foreach ($request->file('images') as $index => $image) {
            $fileName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/images/blog'), $fileName);

            $data = $baseData;
            $data['slug'] = Str::slug($request->title) . '-' . time() . '-' . ($index + 1);
            $data['image'] = 'assets/images/blog/' . $fileName;
            $data['images'] = [$data['image']];

            Article::create($data);
            $createdCount++;
        }

        return redirect()->route('admin.blog.index')->with('success', $createdCount . ' article(s) publié(s) avec succès !');
    }

    /**
     * Affiche le formulaire de modification.
     */
public function edit(Article $blog) // Changé de $article à $blog
    {
        // On garde 'article' pour la vue pour ne pas casser votre fichier Blade
        return view('admin.blog.edit', ['article' => $blog]);
    }

    /**
     * Met à jour un article existant.
     */
    public function update(Request $request, Article $blog) // Changé de $article à $blog
    {
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'excerpt' => 'required',
            'content' => 'required',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if (File::exists(public_path($blog->image))) {
                File::delete(public_path($blog->image));
            }

            $fileName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('assets/images/blog'), $fileName);
            $data['image'] = 'assets/images/blog/' . $fileName;
        }

        $existingImages = is_array($blog->images) ? $blog->images : [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                $image->move(public_path('assets/images/blog'), $fileName);
                $existingImages[] = 'assets/images/blog/' . $fileName;
            }
        }
        $data['images'] = $existingImages;

        $blog->update($data);

        return redirect()->route('admin.blog.index')->with('success', 'Article mis à jour !');
    }

    /**
     * Supprime un article.
     */
    public function destroy(Article $blog) // Changé de $article à $blog
    {
        if (File::exists(public_path($blog->image))) {
            File::delete(public_path($blog->image));
        }

        $blog->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Article supprimé.');
    }
}