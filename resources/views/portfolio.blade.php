@extends('layouts.app')

@section('title', 'Portfolio - Projets réalisés')

@section('content')
    <main class="portfolio-page mt-20 md:mt-24">
        <section class="bg-[#F8F9FC] py-16 md:py-24 lg:py-32">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-[#111827] font-sans tracking-tight mb-4">
                    Portfolio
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
                    <span class="text-[#ef4444]">Portfolio</span>
                </nav>
            </div>
        </section>


        <section class="portfolio-catalog portfolio-container">
            <div class="portfolio-filters" id="filter-buttons" aria-label="Filtrer les projets"
                style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; width: 100%; margin-bottom: 30px;">
                <button class="filter-btn active" type="button" data-filter="all" aria-pressed="true"
                    style="flex: 1 1 auto; text-align: center; padding: 10px 18px; border-radius: 6px; cursor: pointer; white-space: nowrap;">Tous</button>
                @foreach ($projects->pluck('category')->filter()->map(fn ($category) => strtolower(trim($category)) === 'web' ? 'Création web' : $category)->unique()->sort() as $category)
                    <button class="filter-btn" type="button" data-filter="{{ $category }}" aria-pressed="false"
                        style="flex: 1 1 auto; text-align: center; padding: 10px 18px; border-radius: 6px; cursor: pointer; white-space: nowrap;">{{ $category }}</button>
                @endforeach
            </div>

            <div id="portfolio-grid" class="portfolio-grid">
                @forelse($projects as $project)
                    <a href="{{ route('portfolio.show', $project) }}" class="portfolio-card group"
                        aria-label="Découvrir le projet : {{ $project->title }}"
                        data-category="{{ $project->category }}">
                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" loading="lazy">
                        <div class="absolute inset-0 bg-black/60 opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-focus-visible:opacity-100 pointer-events-none"
                            aria-hidden="true"></div>
                        <div class="absolute inset-4 border border-white/80 opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-focus-visible:opacity-100 pointer-events-none"
                            aria-hidden="true"></div>
                        <div class="absolute inset-x-4 bottom-8 flex flex-col items-center text-center text-white opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-300 pointer-events-none">
                            <span class="rounded-md bg-blue-600 px-4 py-2 text-xs sm:text-sm font-medium uppercase tracking-wide">
                                {{ $project->category }}
                            </span>
                            <h2 class="mt-3 text-lg sm:text-2xl font-semibold leading-tight">
                                {{ $project->title }}
                            </h2>
                        </div>
                    </a>
                @empty
                    <p class="portfolio-empty" id="portfolio-empty">Aucun projet n'est disponible pour le moment.</p>
                @endforelse
                @if ($projects->count() > 0)
                    <p class="portfolio-empty" id="portfolio-empty" hidden>Aucun projet dans cette catégorie.</p>
                @endif
            </div>

            @if ($projects->count() > 0)
                <nav id="portfolio-pagination" class="portfolio-pagination" aria-label="Pagination du portfolio"></nav>
            @endif
        </section>

    </main>

    <style>
        .portfolio-page {
            min-height: 70vh;
            background: #fff;
        }

        .portfolio-container {
            width: min(1420px, calc(100% - 48px));
            margin-inline: auto;
        }

        .portfolio-hero {
            display: flex;
            align-items: center;
            min-height: 136px;
            padding: 26px 0;
            background: #f7f8fb;
        }

        .portfolio-hero h1 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 28px;
            font-weight: 800;
            line-height: 1.2;
        }

        .portfolio-hero nav {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-left: 2px;
            color: #6b7280;
            font-size: 10px;
        }

        .portfolio-hero nav a {
            color: inherit;
            text-decoration: none;
        }

        .portfolio-hero nav [aria-current="page"] {
            color: #cf1017;
        }

        .portfolio-catalog {
            padding-top: 37px;
            padding-bottom: 48px;
        }

        .portfolio-filters {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-bottom: 22px;
            overflow-x: auto;
            padding: 0 0 1px;
            scrollbar-width: none;
        }

        .portfolio-filters::-webkit-scrollbar {
            display: none;
        }

        .portfolio-filters .filter-btn {
            flex: 0 0 auto;
            border: 1px solid #e8e8ec;
            border-radius: 3px;
            background: #fff;
            color: #7d8290;
            cursor: pointer;
            font-family: 'Manrope', sans-serif;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
            padding: 9px 13px;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease;
        }

        .portfolio-filters .filter-btn.active {
            border-color: #cf1017;
            background: #cf1017;
            color: #fff;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .portfolio-card {
            position: relative;
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            border: 0;
            border-radius: 12px;
            background: #f0f1f3;
            color: #fff;
            text-decoration: none;
        }

        .portfolio-card[hidden],
        .portfolio-empty[hidden] {
            display: none;
        }

        .portfolio-card img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .portfolio-card:hover img,
        .portfolio-card:focus-visible img {
            transform: scale(1.035);
        }

        .portfolio-card:focus-visible {
            outline: 3px solid #cf1017;
            outline-offset: 3px;
        }

        .portfolio-empty {
            grid-column: 1 / -1;
            margin: 0;
            padding: 48px 0;
            color: #8b91a0;
            text-align: center;
        }

        .portfolio-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            margin-top: 20px;
        }

        .portfolio-page-btn {
            min-width: 29px;
            height: 30px;
            border: 1px solid #e8e8ec;
            border-radius: 4px;
            background: #fff;
            color: #858a98;
            cursor: pointer;
            font-size: 10px;
            font-weight: 700;
            padding: 0 9px;
        }

        .portfolio-page-btn.current {
            border-color: #cf1017;
            background: #cf1017;
            color: #fff;
        }

        .portfolio-page-btn:disabled {
            cursor: default;
            opacity: .4;
        }

        @media (max-width: 760px) {
            .portfolio-container {
                width: min(100% - 32px, 600px);
            }

            .portfolio-filters {
                justify-content: flex-start;
                margin-right: -16px;
                padding-right: 16px;
            }

            .portfolio-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }
        }

        @media (max-width: 480px) {
            .portfolio-container {
                width: calc(100% - 28px);
            }

            .portfolio-hero {
                min-height: 125px;
            }

            .portfolio-catalog {
                padding-top: 24px;
            }

            .portfolio-grid {
                gap: 8px;
            }

            .portfolio-card {
                border-radius: 8px;
            }
        }
    </style>
@endsection

@push('scripts')
    <script src="{{ asset('js/script-portfolio.js') }}"></script>
@endpush
