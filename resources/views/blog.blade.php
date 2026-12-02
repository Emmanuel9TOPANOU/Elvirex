@extends('layouts.app')

@section('title', 'Notre Blog - Actualités et Conseils')

@section('content')


    <main class="blog-page mt-20 md:mt-24">
        <section class="bg-[#F8F9FC] py-16 md:py-24 lg:py-32">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-[#111827] font-sans tracking-tight mb-4">
                    Blog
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
                    <span class="text-[#ef4444]">Blog</span>
                </nav>
            </div>
        </section>

        <section class="blog-catalog py-8 md:py-12">
            <div class="max-w-8x1 mx-auto px-4 sm:px-6 lg:px-8">
                <div class="blog-tabs" aria-label="Filtrer les articles par catégorie">
                    <button class="filter-btn active" type="button" data-category="all" aria-pressed="true">Tous</button>
                    @foreach ($articles->pluck('category')->filter()->unique()->sort() as $category)
                        <button class="filter-btn" type="button" data-category="{{ $category }}"
                            aria-pressed="false">{{ $category }}</button>
                    @endforeach
                </div>

                <div id="blog-grid" class="blog-grid">
                    @forelse($articles as $article)
                        @php
                            $category = strtoupper($article->category);
                            $date = $article->created_at
                                ? \Carbon\Carbon::parse($article->created_at)->locale('fr')->isoFormat('D MMM YYYY')
                                : '';
                        @endphp
                        <article class="blog-card" data-category="{{ $category }}">
                            <a href="{{ route('blog.show', $article->slug) }}" class="blog-card-link"
                                aria-label="{{ $article->title }}">
                                <div class="blog-card-image">
                                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" loading="lazy">
                                    @if ($date)
                                        <span class="blog-date">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path
                                                    d="M7 2v3M17 2v3M3.5 9h17M5.5 4h13A2.5 2.5 0 0 1 21 6.5v12A2.5 2.5 0 0 1 18.5 21h-13A2.5 2.5 0 0 1 3 18.5v-12A2.5 2.5 0 0 1 5.5 4Z"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            {{ $date }}
                                        </span>
                                    @endif
                                </div>
                                <div class="blog-card-body">
                                    <h2>{{ $article->title }}</h2>
                                    <p>{{ Str::limit($article->excerpt, 145) }}</p>
                                </div>
                            </a>
                        </article>
                    @empty
                    @endforelse
                    <p id="blog-empty" class="blog-empty" @if ($articles->isNotEmpty()) hidden @endif>
                        @if ($articles->isEmpty())
                            Aucun article n'est disponible pour le moment.
                        @else
                            Aucun article trouvé dans cette catégorie.
                        @endif
                    </p>
                </div>

                @if ($articles->count() > 0)
                    <nav id="blog-pagination" class="blog-pagination" aria-label="Pagination du blog"></nav>
                @endif
            </div>
        </section>
    </main>

    <style>
        .blog-page {
            background: #fff;
            min-height: 70vh;
        }

        .blog-hero {
            display: flex;
            align-items: center;
            min-height: 166px;
            padding: 32px 0;
            background: #f7f8fb;
        }

        .blog-hero h1 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 32px;
            font-weight: 800;
            line-height: 1.15;
        }

        .blog-hero nav {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-left: 2px;
            color: #6b7280;
            font-size: 11px;
        }

        .blog-hero nav a {
            color: inherit;
            text-decoration: none;
        }

        .blog-hero nav span[aria-current="page"] {
            color: #cf1017;
        }

        .blog-catalog {
            overflow: hidden;
        }

        .blog-tabs {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 30px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .blog-tabs::-webkit-scrollbar {
            display: none;
        }

        .blog-tabs .filter-btn {
            border: 0;
            border-radius: 3px;
            background: #eeeeee;
            color: #8b8fa3;
            flex: 0 0 auto;
            font-family: 'Manrope', sans-serif;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
            padding: 10px 13px;
            transition: background-color .2s ease, color .2s ease;
        }

        .blog-tabs .filter-btn.active {
            background: #cf1017;
            color: #fff;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 34px 28px;
        }

        .blog-card {
            min-width: 0;
            border-radius: 22px;
            background: #f8f9fb;
            overflow: hidden;
        }

        .blog-card-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .blog-card-image {
            height: 235px;
            position: relative;
            overflow: visible;
            border-radius: 22px 22px 0 0;
            background: #eef0f4;
        }

        .blog-card-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            border-radius: 22px 22px 0 0;
            transition: transform .45s ease;
        }

        .blog-card-link:hover .blog-card-image img {
            transform: scale(1.035);
        }

        .blog-date {
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translate(-50%, 50%);
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 34px;
            padding: 7px 16px;
            border-radius: 999px;
            background: #e5b324;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            line-height: 1;
            white-space: nowrap;
        }

        .blog-date svg {
            width: 15px;
            height: 15px;
        }

        .blog-card-body {
            min-height: 170px;
            padding: 34px 22px 26px;
            background: #f8f9fb;
            text-align: center;
        }

        .blog-card-body h2 {
            min-height: 52px;
            margin: 0 auto 14px;
            color: #111827;
            font-size: 22px;
            font-weight: 500;
            line-height: 1.35;
        }

        .blog-card-body p {
            margin: 0 auto;
            max-width: 390px;
            color: #9aa0b0;
            font-size: 14px;
            line-height: 1.65;
        }

        .blog-empty {
            grid-column: 1 / -1;
            text-align: center;
            color: #9ca3af;
            padding: 60px 0;
        }

        .blog-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 38px;
        }

        .blog-page-btn {
            min-width: 34px;
            height: 34px;
            border: 0;
            border-radius: 4px;
            background: #efefef;
            color: #c01820;
            font-size: 12px;
            font-weight: 800;
            padding: 0 12px;
            cursor: pointer;
        }

        .blog-page-btn.current {
            background: #cf1017;
            color: #fff;
        }

        .blog-page-btn:disabled {
            opacity: .35;
            cursor: default;
        }

        @media (max-width: 900px) {
            .blog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 620px) {
            .blog-hero {
                min-height: 140px;
            }

            .blog-catalog {
                padding-top: 20px;
            }

            .blog-tabs {
                margin-right: -16px;
                padding-right: 16px;
                margin-bottom: 18px;
            }

            .blog-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .blog-card-image {
                height: 220px;
            }

            .blog-card-body {
                min-height: 0;
                padding: 30px 14px 20px;
            }

            .blog-card-body h2 {
                min-height: 0;
                font-size: 19px;
            }
        }
    </style>


@endsection

@push('scripts')
    <script src="{{ asset('js/script-blog.js') }}"></script>
@endpush
