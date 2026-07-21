@extends('layouts.admin')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 text-sm">
        <a href="{{ route('admin.projects.index') }}" class="text-gray-500 hover:text-red-600 flex items-center gap-1 transition">
            <i class="ph ph-arrow-left"></i> Retour au portfolio
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Ajouter un projet</h1>
    </div>

    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Nom du projet</label>
                <input type="text" name="title" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Client</label>
                <input type="text" name="client" placeholder="Ex: MTN Bénin" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Catégorie</label>
                <select name="category" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition font-bold text-xs uppercase">
                    <option value="GRAPHISME">Graphisme</option>
                    <option value="WEB">Web</option>
                    <option value="EVENEMENTIEL">Événementiel</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Tags (Séparez par des virgules)</label>
                <input type="text" name="tags" placeholder="Logo, Branding, UI/UX" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Images du projet</label>
            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-red-400 transition relative group">
                <input type="file" name="images[]" multiple required class="absolute inset-0 opacity-0 cursor-pointer">
                <i class="ph ph-images text-4xl text-gray-300 group-hover:text-red-500 transition"></i>
                <p class="text-sm text-gray-500 mt-2">Chaque image sélectionnée créera un projet séparé</p>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Lien du site web</label>
            <input type="url" name="site_links" placeholder="Ex: https://mon-projet-web.com" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            <p class="text-xs text-gray-500">Saisissez l'adresse de déploiement en ligne (Utile principalement pour la catégorie WEB).</p>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Description du projet</label>
            <textarea name="description" rows="5" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"></textarea>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Résultats clés (Un par ligne)</label>
            <textarea name="results" rows="3" placeholder="Augmentation de 20% de visibilité&#10;Identité visuelle modernisée" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"></textarea>
        </div>

        <button type="submit" class="w-full bg-black text-white py-4 rounded-xl font-bold hover:bg-gray-900 transition shadow-lg">
            Enregistrer le projet
        </button>
    </form>
</div>
@endsection