@extends('layouts.admin')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.partners.index') }}" class="text-gray-500 hover:text-red-600 text-sm flex items-center gap-1 transition">
            <i class="ph ph-arrow-left"></i> Retour aux émissions
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2 font-lora">Nouvelle Émission</h1>
    </div>

    <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Titre de l'émission</label>
                <input type="text" name="name" placeholder="Ex: Le Grand Journal" value="{{ old('name') }}" 
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('name') ring-2 ring-red-500 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Catégorie / Thématique</label>
                <input type="text" name="category" placeholder="Ex: Culture, Politique, Sport" value="{{ old('category') }}" 
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('category') ring-2 ring-red-500 @enderror">
                @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Lien de la vidéo YouTube</label>
            <input type="url" name="reach" placeholder="Ex: https://www.youtube.com/watch?v=..." value="{{ old('reach') }}" 
                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('reach') ring-2 ring-red-500 @enderror">
            <p class="text-[11px] text-gray-400 italic">Insérez l'URL complète de la vidéo YouTube (ex: tirée de la barre d'adresse ou du bouton partager).</p>
            @error('reach') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Affiche ou Image de couverture (Miniature)</label>
            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center hover:border-red-400 transition relative group cursor-pointer">
                <input type="file" name="image" required class="absolute inset-0 opacity-0 cursor-pointer">
                <i class="ph ph-cloud-arrow-up text-4xl text-gray-300 group-hover:text-red-500 transition"></i>
                <p class="text-sm text-gray-500 mt-2 font-medium">Cliquez pour uploader l'image principale</p>
                <p class="text-[10px] text-gray-400">PNG, JPG ou WEBP (Max 2Mo)</p>
            </div>
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Description / Synopsis de l'émission</label>
            <textarea name="description" rows="4" placeholder="Décrivez brièvement le contenu de ce numéro ou programme..." 
                class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition @error('description') ring-2 ring-red-500 @enderror">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Durée de la vidéo</label>
                <input type="text" name="experience" value="{{ old('experience') }}" placeholder="Ex: 45:10 mins" 
                    class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition">
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-black text-white py-4 rounded-xl font-bold hover:bg-gray-900 transition shadow-lg flex items-center justify-center gap-2">
                <i class="ph ph-plus-circle text-xl"></i> Publier l'émission
            </button>
        </div>
    </form>
</div>
@endsection