@extends('layouts.admin')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.blog.index') }}" class="text-gray-500 hover:text-red-600 text-sm flex items-center gap-1 transition">
            <i class="ph ph-arrow-left"></i> Retour à la liste des articles
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier l'article : <span class="text-red-600">{{ $article->title }}</span></h1>
    </div>

    <form action="{{ route('admin.blog.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Titre de l'article</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" 
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('title') ring-2 ring-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Catégorie</label>
                <select name="category" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition uppercase text-xs font-bold">
                    <option value="COMMUNICATION" {{ $article->category == 'COMMUNICATION' ? 'selected' : '' }}>Communication</option>
                    <option value="DIGITAL" {{ $article->category == 'DIGITAL' ? 'selected' : '' }}>Digital</option>
                    <option value="FORMATIONS" {{ $article->category == 'FORMATIONS' ? 'selected' : '' }}>Formations</option>
                </select>
            </div>
        </div>

        <div class="space-y-4">
            <label class="text-sm font-bold text-gray-700">Image de couverture</label>
            
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div class="w-24 h-16 rounded-lg overflow-hidden shadow-sm border border-white">
                    <img src="{{ asset($article->image) }}" class="w-full h-full object-cover" alt="Current Image">
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Image actuelle</p>
                    <p class="text-[10px] text-gray-400">Laissez vide pour conserver l'image actuelle</p>
                </div>
            </div>

            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center hover:border-red-400 transition cursor-pointer relative group">
                <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer">
                <i class="ph ph-cloud-arrow-up text-4xl text-gray-300 group-hover:text-red-400 transition"></i>
                <p class="text-sm text-gray-500 mt-2 font-medium">Remplacer l'image (Optionnel)</p>
                <p class="text-[10px] text-gray-400">PNG, JPG ou WEBP (Max 2Mo)</p>
            </div>
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Ajouter d'autres images</label>
            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center hover:border-red-400 transition cursor-pointer relative">
                <input type="file" name="images[]" multiple class="absolute inset-0 opacity-0 cursor-pointer">
                <i class="ph ph-images text-4xl text-gray-300"></i>
                <p class="text-sm text-gray-500 mt-2">Sélectionnez plusieurs images pour enrichir l'article</p>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Résumé (Aperçu rapide)</label>
            <textarea name="excerpt" rows="3" 
                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('excerpt') ring-2 ring-red-500 @enderror">{{ old('excerpt', $article->excerpt) }}</textarea>
            @error('excerpt') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Contenu de l'article</label>
            <textarea name="content" rows="12" 
                class="w-full p-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('content') ring-2 ring-red-500 @enderror">{{ old('content', $article->content) }}</textarea>
            @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-3 p-4 bg-yellow-50/50 rounded-xl border border-yellow-100">
            <input type="checkbox" name="is_featured" id="featured" value="1" 
                {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}
                class="w-5 h-5 accent-red-600 rounded">
            <label for="featured" class="text-sm font-bold text-gray-700 cursor-pointer italic">
                Mettre cet article en avant (Featured)
            </label>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 pt-4">
            <button type="submit" class="flex-1 bg-black text-white py-4 rounded-xl font-bold hover:bg-gray-900 transition shadow-lg flex items-center justify-center gap-2">
                <i class="ph ph-floppy-disk text-xl"></i> Enregistrer les modifications
            </button>
            <a href="{{ route('admin.blog.index') }}" class="sm:w-1/3 bg-gray-100 text-gray-600 py-4 rounded-xl font-bold hover:bg-gray-200 transition text-center">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection