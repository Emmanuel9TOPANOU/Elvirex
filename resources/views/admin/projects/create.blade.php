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
                <label for="started_at" class="text-sm font-bold text-gray-700">Date de début du projet</label>
                <input id="started_at" type="date" name="started_at" value="{{ old('started_at') }}"
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
                @error('started_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="duration" class="text-sm font-bold text-gray-700">Durée du projet</label>
                <input id="duration" type="text" name="duration" value="{{ old('duration') }}"
                    placeholder="Ex: 1 mois"
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
                @error('duration') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Catégorie</label>
                <select name="category" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition font-bold text-xs uppercase">
                    <option value="GRAPHISME">Graphisme</option>
                    <option value="Branding &amp; Identité visuelle">Branding &amp; Identité visuelle</option>
                    <option value="Création web">Création web</option>
                    <option value="Marketing Digital">Marketing Digital</option>
                    <option value="Formation">Formation</option>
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
            <label for="features" class="text-sm font-bold text-gray-700">Fonctionnalités (une par ligne)</label>
            <textarea id="features" name="features" rows="5" placeholder="Soumission de documents en ligne&#10;Espace membre sécurisé&#10;Interface responsive"
                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">{{ old('features') }}</textarea>
            @error('features') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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