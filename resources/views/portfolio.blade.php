@extends('layouts.app')

@section('title', 'Notre Portfolio - Projets Réalisés')

@section('content')
<main class="mt-24">

 <section class="relative h-[70vh] md:h-[80vh] lg:h-[85vh] bg-cover bg-center text-white flex items-center justify-center p-4"
         style="background-image: url('{{ asset('assets/images/Elvi_15.jpeg') }}');">
    <div class="absolute inset-0 bg-black opacity-75"></div>
    <div class="relative z-10 text-center px-4">
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold tracking-wider mb-4" data-aos="fade-down">Notre Portfolio</h1>
        <p class="text-lg md:text-xl lg:text-2xl text-yellow-100 font-light max-w-2xl mx-auto" data-aos="fade-up">
            Découvrez nos projets qui ont permis à nos clients d'atteindre leurs objectifs.
        </p>
    </div>
</section>

    <div class="container mx-auto mt-10 px-4">
        <div class="flex flex-col sm:flex-row items-center bg-white border border-gray-100 shadow-md rounded-2xl p-2 gap-3 sm:gap-4 max-w-2xl mx-auto mb-12">
            <div class="flex items-center text-gray-500 shrink-0 px-3 sm:pl-4 sm:pr-5 border-b sm:border-b-0 sm:border-r border-gray-100 w-full sm:w-auto justify-between sm:justify-start pb-2 sm:pb-0">
                <span class="font-bold text-[10px] uppercase tracking-widest whitespace-nowrap">Filtrer :</span>
                <span class="sm:hidden text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </div>

            <div id="filter-buttons" class="flex items-center gap-2 sm:gap-4 overflow-x-auto no-scrollbar py-1 w-full px-1 sm:px-0">
                <button class="filter-btn bg-red-600 text-white px-3 py-2 rounded-xl font-bold text-xs shrink-0 shadow-sm transition-all hover:bg-red-700 active:scale-95" data-filter="all">
                    Tous
                </button>
                <button class="filter-btn bg-gray-50 text-gray-600 px-3 py-2 rounded-xl font-bold text-xs shrink-0 transition-all hover:bg-gray-100 hover:text-gray-900 active:scale-95 border border-transparent hover:border-gray-200" data-filter="GRAPHISME">
                    Graphisme
                </button>
                <button class="filter-btn bg-gray-50 text-gray-600 px-3 py-2 rounded-xl font-bold text-xs shrink-0 transition-all hover:bg-gray-100 hover:text-gray-900 active:scale-95 border border-transparent hover:border-gray-200" data-filter="WEB">
                    Web
                </button>
                <button class="filter-btn bg-gray-50 text-gray-600 px-3 py-2 rounded-xl font-bold text-xs shrink-0 transition-all hover:bg-gray-100 hover:text-gray-900 active:scale-95 border border-transparent hover:border-gray-200" data-filter="EVENEMENTIEL">
                    Événementiel
                </button>
            </div>
        </div>

        <div id="portfolio-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-4 py-12 max-w-7xl mx-auto">
            @forelse($projects as $project)
                <div class="portfolio-item bg-white rounded-lg shadow-md overflow-hidden border border-gray-100 hover:shadow-2xl transform hover:scale-105 transition duration-300 group cursor-pointer w-full"
                    data-category="{{ strtoupper($project->category) }}"
                    data-image="{{ asset($project->image) }}"
                    data-title="{{ $project->title }}"
                    data-client="{{ $project->client ?? 'Client Privé' }}"
                    data-description="{{ $project->description }}"
                    data-results="{{ $project->results ?? '' }}"
                    data-link="{{ is_array($project->site_links) ? ($project->site_links[0] ?? '') : ($project->site_links ?? '') }}"
                    data-tags="{{ $project->tags ?? '' }}">
                    
                    <div class="h-64 overflow-hidden">
                        <img src="{{ asset($project->image) }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500" 
                             alt="{{ $project->title }}">
                    </div>
                    
                    <div class="p-5 space-y-3">
                        <p class="text-xs font-bold text-red-600 uppercase tracking-wider">{{ $project->category }}</p>
                        <h3 class="text-lg font-extrabold text-black leading-tight">{{ $project->title }}</h3>
                        <p class="text-sm text-gray-500 line-clamp-3">{{ $project->description }}</p>
                        <button class="inline-block text-red-600 font-bold text-sm pt-2 hover:text-yellow-600 transition-colors">
                            Voir le projet &rarr;
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <p class="text-gray-500 italic text-lg">Aucun projet n'est disponible pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div id="project-modal" class="fixed inset-0 z-[100] hidden bg-black bg-opacity-80 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-3xl rounded-xl overflow-hidden shadow-2xl relative flex flex-col md:flex-row max-h-[90vh]">
            
            <button id="close-modal" class="absolute top-3 right-3 text-gray-400 hover:text-black z-50 transition bg-white rounded-full p-1 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>

            <div class="w-full md:w-5/12 h-48 md:h-auto">
                <img id="modal-image" src="" class="w-full h-full object-cover" alt="Projet">
            </div>

            <div class="w-full md:w-7/12 p-6 md:p-8 overflow-y-auto flex flex-col justify-between">
                <div>
                    <span id="modal-category" class="text-red-600 font-bold uppercase text-xs tracking-widest"></span>
                    <h2 id="modal-title" class="text-2xl font-bold text-gray-900 mt-1 leading-tight"></h2>
                    <p class="text-gray-500 mt-1 text-xs italic">Client : <span id="modal-client" class="text-black font-semibold"></span></p>
                    
                    <div class="mt-5">
                        <h4 class="font-bold text-gray-900 border-b border-gray-100 pb-1 text-sm">À propos</h4>
                        <p id="modal-description" class="text-gray-600 leading-relaxed mt-2 text-xs"></p>
                    </div>
                    
                    <div class="mt-5">
                        <h4 class="font-bold text-gray-900 border-b border-gray-100 pb-1 text-sm">Résultats clés</h4>
                        <ul id="modal-results" class="mt-3 space-y-2 text-xs text-gray-600 list-disc pl-4">
                        </ul>
                    </div>
                </div>

          <div class="mt-6 space-y-4">
    <div class="flex flex-wrap gap-2" id="modal-tags"></div>
    
    {{-- Conteneur du lien dynamique vers le site web en ligne --}}
    <div id="modal-link-container" class="hidden pt-2 border-t border-gray-100">
        <h4 class="font-bold text-gray-900 text-sm mb-2">Lien du projet</h4>
        <a id="modal-project-link" href="" target="_blank" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 px-4 rounded-xl font-bold text-center transition shadow-md flex items-center justify-center gap-2 text-xs uppercase tracking-wider">
            <i class="ph ph-globe text-base"></i> Visiter le site en ligne
        </a>
    </div>
</div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/script-portfolio.js') }}"></script>
@endpush