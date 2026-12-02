@extends('layouts.admin')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-gray-500 hover:text-red-600 text-sm flex items-center gap-1 transition">
            <i class="ph ph-arrow-left"></i> Retour au portfolio
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier le projet : <span class="text-red-600">{{ $project->title }}</span></h1>
    </div>

    <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Nom du projet</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" 
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('title') ring-2 ring-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Client</label>
                <input type="text" name="client" value="{{ old('client', $project->client) }}" 
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            </div>

            <div class="space-y-2">
                <label for="started_at" class="text-sm font-bold text-gray-700">Date de début du projet</label>
                <input id="started_at" type="date" name="started_at"
                    value="{{ old('started_at', $project->started_at?->format('Y-m-d')) }}"
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
                @error('started_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="duration" class="text-sm font-bold text-gray-700">Durée du projet</label>
                <input id="duration" type="text" name="duration" value="{{ old('duration', $project->duration) }}"
                    placeholder="Ex: 1 mois"
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
                @error('duration') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Catégorie</label>
                <select name="category" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition font-bold text-xs uppercase">
                    <option value="GRAPHISME" {{ $project->category == 'GRAPHISME' ? 'selected' : '' }}>Graphisme</option>
                    @if ($project->category === 'WEB')
                        <option value="WEB" selected>Création web</option>
                    @endif
                    <option value="Branding &amp; Identité visuelle" {{ $project->category == 'Branding & Identité visuelle' ? 'selected' : '' }}>Branding &amp; Identité visuelle</option>
                    <option value="Création web" {{ $project->category == 'Création web' ? 'selected' : '' }}>Création web</option>
                    <option value="Marketing Digital" {{ $project->category == 'Marketing Digital' ? 'selected' : '' }}>Marketing Digital</option>
                    <option value="Formation" {{ $project->category == 'Formation' ? 'selected' : '' }}>Formation</option>
                    <option value="EVENEMENTIEL" {{ $project->category == 'EVENEMENTIEL' ? 'selected' : '' }}>Événementiel</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Tags (séparés par des virgules)</label>
                <input type="text" name="tags" value="{{ old('tags', $project->tags) }}" 
                    placeholder="Branding, UI/UX, SEO" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            </div>
        </div>

        <div class="space-y-4">
            <label class="text-sm font-bold text-gray-700">Visuel du projet</label>
            
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div class="w-32 h-20 rounded-lg overflow-hidden shadow-sm border border-white">
                    <img src="{{ asset($project->image) }}" class="w-full h-full object-cover" alt="Projet actuel">
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase">Image actuelle</p>
                    <p class="text-[10px] text-gray-400 font-medium italic underline">Ne rien sélectionner pour la conserver</p>
                </div>
            </div>

            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center hover:border-red-400 transition relative group">
                <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer">
                <i class="ph ph-cloud-arrow-up text-4xl text-gray-300 group-hover:text-red-500 transition"></i>
                <p class="text-sm text-gray-500 mt-2 font-medium">Changer l'image principale</p>
            </div>
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Ajouter d'autres images</label>
            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center hover:border-red-400 transition relative group">
                <input type="file" name="images[]" multiple class="absolute inset-0 opacity-0 cursor-pointer">
                <i class="ph ph-images text-4xl text-gray-300 group-hover:text-red-500 transition"></i>
                <p class="text-sm text-gray-500 mt-2 font-medium">Vous pouvez ajouter plusieurs images à ce projet</p>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Lien du site web</label>
            <input type="url" name="site_links" value="{{ old('site_links', implode(PHP_EOL, $project->site_links ?? [])) }}" placeholder="Ex: https://mon-projet-web.com" 
                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            <p class="text-xs text-gray-500">Adresse de déploiement en ligne, utile principalement pour la catégorie WEB.</p>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Description du projet</label>
            <textarea name="description" rows="6" 
                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('description') ring-2 ring-red-500 @enderror">{{ old('description', $project->description) }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label for="features" class="text-sm font-bold text-gray-700">Fonctionnalités (une par ligne)</label>
            <textarea id="features" name="features" rows="5"
                placeholder="Soumission de documents en ligne&#10;Espace membre sécurisé&#10;Interface responsive"
                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">{{ old('features', implode(PHP_EOL, $project->features ?? [])) }}</textarea>
            @error('features') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Résultats clés (un par ligne)</label>
            <textarea name="results" rows="3" placeholder="Ex: +50% de trafic&#10;Identité visuelle complète" 
                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition italic text-sm">{{ old('results', $project->results) }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 pt-4">
            <button type="submit" class="flex-1 bg-black text-white py-4 rounded-xl font-bold hover:bg-gray-900 transition shadow-lg flex items-center justify-center gap-2">
                <i class="ph ph-check-square-offset text-xl"></i> Mettre à jour le projet
            </button>
            <a href="{{ route('admin.projects.index') }}" class="sm:w-1/3 bg-gray-100 text-gray-600 py-4 rounded-xl font-bold hover:bg-gray-200 transition text-center flex items-center justify-center">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection