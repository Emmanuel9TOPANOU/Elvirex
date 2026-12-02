@extends('layouts.app')

@section('title', 'Elvirex TV - Émissions')

@section('content')
<main class="mt-24">


  <!-- Section Héro : Chaine Elvirex TV -->
        <section class="bg-[#F8F9FC] py-16 md:py-24 lg:py-32">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-[#111827] font-sans tracking-tight mb-4">
                    Elvirex TV
                </h1>

                <!-- Fil d'Ariane (Breadcrumb) -->
                <nav class="flex items-center space-x-2 text-sm md:text-base">
                    <a href="{{ url('/') }}" class="text-gray-500 hover:text-gray-700 transition-colors">Accueil</a>
                    <span class="text-gray-400">
                        <!-- Icône flèche droite -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                    <span class="text-[#ef4444]">Elvirex TV</span>
                </nav>
            </div>
        </section>

    <!-- Section Grille des Émissions -->
   <!-- Section Grille des Émissions -->
    <section class="bg-white py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            

            @if($emissions->isNotEmpty())
                <div class="flex flex-wrap justify-center gap-3 mb-8" id="emission-filters" aria-label="Filtrer les émissions">
                    <button type="button" class="emission-filter active px-4 py-2 rounded-full bg-[#CA161A] text-white text-sm font-semibold"
                        data-emission-filter="all" aria-pressed="true">Toutes</button>
                    @foreach($emissions->pluck('category')->filter()->unique()->sort() as $category)
                        <button type="button" class="emission-filter px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200 transition"
                            data-emission-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($emissions as $emission)
                    <article class="emission-card bg-white flex flex-col group"
                        data-category="{{ $emission->category }}">
                        <a href="{{ route('partner.details', $emission->slug) }}" class="block h-52 w-full rounded-xl overflow-hidden bg-gray-100 mb-3.5">
                            <img src="{{ asset($emission->image) }}" alt="{{ $emission->name }}"
                                class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500 ease-in-out" loading="lazy" />
                        </a>

                        <div class="flex flex-col flex-1">
                            <div class="flex flex-wrap items-center gap-3.5 mb-2.5 text-xs text-gray-500">
                                <span class="inline-block bg-[#e5b324] text-white px-3 py-1 rounded-full font-medium leading-none">
                                    {{ $emission->category }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <i class="ph ph-eye text-sm text-gray-500" aria-hidden="true"></i>
                                    {{ $emission->views ?? 0 }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <i class="ph ph-clock text-sm text-gray-500" aria-hidden="true"></i>
                                    {{ $emission->experience ?: 'Durée non précisée' }}
                                </span>
                            </div>

                            <h3 class="text-base md:text-lg font-medium text-[#1f2937] leading-snug mb-3 group-hover:text-[#b91c1c] transition duration-300">
                                <a href="{{ route('partner.details', $emission->slug) }}">
                                    {{ $emission->name }}
                                </a>
                            </h3>

                            <p class="text-gray-500 text-xs md:text-sm mb-3 line-clamp-3">
                                {{ $emission->description }}
                            </p>

                            <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between gap-2 text-xs text-gray-400">
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="ph ph-calendar-blank text-sm text-gray-400" aria-hidden="true"></i>
                                    {{ $emission->created_at ? $emission->created_at->locale('fr')->isoFormat('D MMMM YYYY') : 'Date non précisée' }}
                                </span>
                                <a href="{{ route('partner.details', $emission->slug) }}"
                                    class="inline-flex items-center gap-1 text-[#991b1b] font-semibold hover:underline">
                                    Regarder <i class="ph ph-play-circle text-sm" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-10 text-gray-500 italic">
                        Aucune émission enregistrée pour le moment.
                    </div>
                @endforelse
            </div>

            @if($emissions->isNotEmpty())
                <div class="text-center mt-10">
                    <a href="{{ route('partner.details', $emissions->first()->slug) }}"
                        class="inline-flex items-center justify-center bg-[#991b1b] hover:bg-[#7f1d1d] text-white text-xs font-semibold px-6 py-2.5 rounded shadow transition duration-300">
                        Voir plus de vidéos
                    </a>
                </div>
            @endif
        </div>
    </section>

   
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/script-pub.js') }}"></script>
@endpush