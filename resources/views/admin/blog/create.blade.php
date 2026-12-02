@extends('layouts.admin')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.blog.index') }}" class="text-gray-500 hover:text-red-600 text-sm flex items-center gap-1">
            <i class="ph ph-arrow-left"></i> Retour à la liste
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Créer un nouvel article</h1>
    </div>

    <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Titre de l'article</label>
                <input type="text" name="title" placeholder="Ex: Les tendances digitales 2026" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Catégorie</label>
                <select name="category" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition uppercase text-xs font-bold">
                    <option value="Branding">Branding</option>
                    <option value="Marketing digital">Marketing digital</option>
                    <option value="Création web">Création web</option>
                    <option value="Communication">Communication</option>
                    <option value="Community management">Community management</option>
                    <option value="FORMATIONS">Création web</option>
                </select>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Images de l'article</label>
            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center hover:border-red-400 transition cursor-pointer relative">
                <input type="file" name="images[]" multiple required class="absolute inset-0 opacity-0 cursor-pointer">
                <i class="ph ph-images text-4xl text-gray-300"></i>
                <p class="text-sm text-gray-500 mt-2">Chaque image sélectionnée créera un article séparé</p>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Résumé</label>
            <textarea name="excerpt" rows="2" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"></textarea>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Contenu complet</label>
            <textarea name="content" rows="10" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"></textarea>
        </div>

        <div class="flex items-center gap-3">
            <input type="checkbox" name="is_featured" id="featured" class="w-5 h-5 accent-red-600">
            <label for="featured" class="text-sm font-semibold text-gray-700 italic">Mettre cet article à la une</label>
        </div>

        <button type="submit" class="w-full bg-black text-white py-4 rounded-xl font-bold hover:bg-gray-900 transition shadow-lg flex items-center justify-center gap-2">
            <i class="ph ph-check-circle"></i> Publier l'article
        </button>
    </form>
</div>
@endsection