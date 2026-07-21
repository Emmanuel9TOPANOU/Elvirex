@extends('layouts.admin')

@section('admin_content')
<div class="space-y-8 animate-in fade-in duration-500">
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">
                Tableau de <span class="text-red-600">Bord</span>
            </h1>
            <p class="text-gray-500 font-medium">Gestion centralisée de la plateforme Elvirex Communication.</p>
        </div>
        <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-red-50 text-red-600 flex items-center justify-center rounded-xl">
                <i class="ph-bold ph-calendar-blank text-xl"></i>
            </div>
            <div class="pr-4">
                <p class="text-[10px] uppercase font-bold text-gray-400 leading-none">Date du jour</p>
                {{-- Formatage de date professionnel --}}
                <span class="text-sm font-bold text-gray-700">{{ now()->translatedFormat('d M Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Stats Grid Dynamique --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        
        {{-- Card Blog --}}
        <div class="group bg-white p-1 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md hover:border-red-100 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="w-14 h-14 bg-red-50 text-red-600 flex items-center justify-center rounded-2xl group-hover:scale-110 transition-transform">
                        <i class="ph-fill ph-article text-3xl"></i>
                    </div>
                    <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-lg">En ligne</span>
                </div>
                <div class="mt-5">
                    {{-- Affiche le nombre réel d'articles --}}
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                        {{ number_format($articlesCount ?? 0, 0, ',', ' ') }}
                    </h3>
                    <p class="text-gray-500 font-semibold text-sm">Articles de Blog</p>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 rounded-b-[22px] flex justify-between items-center group-hover:bg-red-50 transition-colors">
                <a href="{{ route('admin.blog.index') }}" class="text-xs font-bold text-gray-400 group-hover:text-red-600 font-inter">Gérer le blog</a>
                <i class="ph ph-arrow-right text-gray-300 group-hover:text-red-400"></i>
            </div>
        </div>

        {{-- Card Portfolio --}}
        <div class="group bg-white p-1 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-100 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 flex items-center justify-center rounded-2xl group-hover:scale-110 transition-transform">
                        <i class="ph-fill ph-briefcase text-3xl"></i>
                    </div>
                    <span class="text-xs font-bold text-blue-500 bg-blue-50 px-2 py-1 rounded-lg">Projets</span>
                </div>
                <div class="mt-5">
                    {{-- Affiche le nombre réel de projets --}}
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                        {{ number_format($projectsCount ?? 0, 0, ',', ' ') }}
                    </h3>
                    <p class="text-gray-500 font-semibold text-sm">Projets Réalisés</p>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 rounded-b-[22px] flex justify-between items-center group-hover:bg-blue-50 transition-colors">
                <a href="{{ route('admin.projects.index') }}" class="text-xs font-bold text-gray-400 group-hover:text-blue-600 font-inter">Voir le portfolio</a>
                <i class="ph ph-arrow-right text-gray-300 group-hover:text-blue-400"></i>
            </div>
        </div>

        {{-- Card Partners --}}
        <div class="group bg-white p-1 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md hover:border-green-100 transition-all duration-300">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="w-14 h-14 bg-green-50 text-green-600 flex items-center justify-center rounded-2xl group-hover:scale-110 transition-transform">
                        <i class="ph-fill ph-users-three text-3xl"></i>
                    </div>
                    <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-lg">Partenaires</span>
                </div>
                <div class="mt-5">
                    {{-- Affiche le nombre réel de partenaires --}}
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight">
                        {{ number_format($partnersCount ?? 0, 0, ',', ' ') }}
                    </h3>
                    <p class="text-gray-500 font-semibold text-sm">Annonceurs Actifs</p>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-3 rounded-b-[22px] flex justify-between items-center group-hover:bg-green-50 transition-colors">
                <a href="{{ route('admin.partners.index') }}" class="text-xs font-bold text-gray-400 group-hover:text-green-600 font-inter">Espace Publicité</a>
                <i class="ph ph-arrow-right text-gray-300 group-hover:text-green-400"></i>
            </div>
        </div>
    </div>

    {{-- Section Statut & Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Raccourcis --}}
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="ph ph-lightning text-yellow-500"></i> Actions Rapides
            </h3>
            <div class="grid grid-cols-2 gap-4 font-inter">
                <a href="{{ route('admin.blog.create') }}" class="flex flex-col items-center justify-center p-6 bg-gray-50 rounded-2xl hover:bg-red-600 hover:text-white transition-all group border border-transparent hover:border-red-200">
                    <i class="ph-bold ph-plus-circle text-2xl mb-2 text-red-600 group-hover:text-white"></i>
                    <span class="text-sm font-bold">Nouvel Article</span>
                </a>
                <a href="{{ route('admin.projects.create') }}" class="flex flex-col items-center justify-center p-6 bg-gray-50 rounded-2xl hover:bg-gray-900 hover:text-white transition-all group border border-transparent hover:border-gray-800">
                    <i class="ph-bold ph-folder-plus text-2xl mb-2 text-gray-400 group-hover:text-white"></i>
                    <span class="text-sm font-bold">Nouveau Projet</span>
                </a>
            </div>
        </div>

      
    </div>
</div>
@endsection