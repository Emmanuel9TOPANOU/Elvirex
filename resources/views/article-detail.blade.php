@extends('layouts.app')

@section('title', $article->title . ' | Blog Elvirex')

@section('content')
    @php
        preg_match_all('/[\p{L}\p{N}]+/u', strip_tags($article->content), $articleWords);
        $readingMinutes = max(1, (int) ceil(count($articleWords[0]) / 200));
    @endphp
   <main class="blog-detail-page mt-24">
        
        <section class="detail-hero">
            <div class="detail-container">
                <h1>Blog</h1>
                <nav aria-label="Fil d’Ariane">
                    <a href="{{ url('/') }}">Accueil</a>
                    <span aria-hidden="true">›</span>
                    <a href="{{ route('blog') }}">Blog</a>
                    <span aria-hidden="true">›</span>
                    <span class="detail-crumb-current" aria-current="page">{{ $article->title }}</span>
                </nav>
            </div>
        </section>

        <div class="detail-container detail-layout">
            <article class="detail-article">
                <img class="detail-cover" src="{{ asset($article->image) }}" alt="{{ $article->title }}">

                <div class="detail-meta">
                    <span><i class="ph ph-user-circle" aria-hidden="true"></i> Par {{ $article->author }}</span>
                    <span><i class="ph ph-calendar-blank" aria-hidden="true"></i> {{ $article->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}</span>
                    <span><i class="ph ph-clock" aria-hidden="true"></i> {{ $readingMinutes }} min de lecture</span>
                    <span class="detail-category">{{ $article->category }}</span>
                </div>

                <h2 class="detail-title">{{ $article->title }}</h2>
                @if($article->excerpt)
                    <p class="detail-excerpt">{{ $article->excerpt }}</p>
                @endif

                <div class="detail-content">
                    {!! $article->content !!}
                </div>

                <div class="detail-share">
                    <span>Retrouvez-nous :</span>
                    @php
                        $socials = [
                            [
                                'icon' => 'ph-instagram-logo',
                                'url' => 'https://www.instagram.com/elvirex_communication?igsh=MWJkY2I3eWwyazRraQ==',
                                'label' => 'Instagram',
                            ],
                            [
                                'icon' => 'ph-facebook-logo',
                                'url' => 'https://www.facebook.com/profile.php?id=100081343812802',
                                'label' => 'Facebook',
                            ],
                            [
                                'icon' => 'ph-tiktok-logo',
                                'url' => 'https://www.tiktok.com/@elvirex12?_r=1&_t=ZS-93xwMCUgCt2',
                                'label' => 'TikTok',
                            ],
                        ];
                    @endphp
                    @foreach ($socials as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}">
                            <i class="ph {{ $social['icon'] }}"></i>
                        </a>
                    @endforeach
                </div>
            </article>

            <aside class="detail-sidebar">
                <section class="detail-panel">
                    <h2>Catégories</h2>
                    <div class="detail-category-list">
                        @forelse($categoryCounts as $category => $count)
                            <span class="detail-category-chip">{{ $category }} ({{ $count }})</span>
                        @empty
                            <span class="detail-category-chip">{{ $article->category }} (1)</span>
                        @endforelse
                    </div>
                </section>

                <section class="detail-panel detail-related">
                    <h2>Vous pouvez lire aussi</h2>
                    <div class="detail-related-list">
                        @forelse($relatedArticles as $related)
                            <a class="detail-related-item" href="{{ route('blog.show', $related->slug) }}">
                                <img src="{{ asset($related->image) }}" alt="" loading="lazy">
                                <span class="detail-related-text">
                                    <strong>{{ $related->title }}</strong>
                                    <small><i class="ph ph-calendar-blank" aria-hidden="true"></i> {{ $related->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}</small>
                                </span>
                            </a>
                        @empty
                            <p class="detail-no-related">Aucun autre article pour le moment.</p>
                        @endforelse
                    </div>
                </section>
            </aside>
        </div>
    </main>

    <style>
        .blog-detail-page {
            background: #fff;
            color: #111827;
            min-height: 70vh;
        }

        .detail-container {
            width: min(2120px, calc(100% - 40px));
            margin: 0 auto;
        }

        .detail-hero {
            display: flex;
            align-items: center;
            min-height: 220px;
            padding: 64px 0;
            background: #f7f8fb;
        }

        .detail-hero h1 {
            margin: 0 0 10px;
            font-size: 40px;
            font-weight: 800;
            line-height: 1.2;
        }

        .detail-hero nav {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #667085;
            font-size: 13px;
            line-height: 1.5;
        }

        .detail-hero nav a {
            color: inherit;
            text-decoration: none;
        }

        .detail-crumb-current {
            color: #cf1017;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .detail-layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(245px, 1fr);
            align-items: start;
            gap: 20px;
            padding-top: 30px;
            padding-bottom: 48px;
        }

        .detail-cover {
            display: block;
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .detail-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px 14px;
            margin: 12px 0 10px;
            color: #969baa;
            font-size: 10px;
        }

        .detail-meta span:not(.detail-category) {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .detail-meta i,
        .detail-related-item small i {
            font-size: 13px;
        }

        .detail-category {
            padding: 4px 11px;
            border-radius: 999px;
            background: #e7b723;
            color: #fff;
            font-size: 10px;
        }

        .detail-title {
            margin: 8px 0 12px;
            color: #111827;
            font-size: 23px;
            font-weight: 800;
            line-height: 1.28;
        }

        .detail-excerpt {
            margin: 0 0 16px;
            color: #858b99;
            font-size: 12px;
            line-height: 1.6;
        }

        .detail-content {
            color: #858b99;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .detail-content h2,
        .detail-content h3,
        .detail-content h4 {
            margin: 20px 0 8px;
            color: #20232b;
            font-size: 15px;
            font-weight: 800;
        }

        .detail-content p {
            margin: 0 0 12px;
        }

        .detail-content img {
            max-width: 100%;
            height: auto;
        }

        .detail-share {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid #e8e8e8;
            color: #4b5563;
            font-size: 11px;
        }

        .detail-share a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #cf1017;
            color: #fff;
            font-size: 12px;
            text-decoration: none;
        }

        .detail-sidebar {
            display: grid;
            gap: 20px;
        }

        .detail-panel {
            padding: 12px;
            border: 1px solid #e8e8e8;
            border-radius: 7px;
            box-shadow: 0 1px 5px rgb(15 23 42 / 8%);
        }

        .detail-panel h2 {
            position: relative;
            margin: 0 0 12px;
            padding-bottom: 6px;
            color: #4b5563;
            font-size: 13px;
            font-weight: 500;
        }

        .detail-panel h2::after {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 15px;
            height: 1px;
            background: #e2ad20;
            content: "";
        }

        .detail-category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .detail-category-chip {
            padding: 6px 10px;
            border: 1px solid #e8e8e8;
            border-radius: 2px;
            color: #8b91a0;
            font-size: 9px;
        }

        .detail-related-list {
            display: grid;
            gap: 10px;
        }

        .detail-related-item {
            display: grid;
            grid-template-columns: 76px minmax(0, 1fr);
            gap: 8px;
            color: inherit;
            text-decoration: none;
        }

        .detail-related-item img {
            width: 76px;
            height: 60px;
            object-fit: cover;
        }

        .detail-related-text {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
        }

        .detail-related-text strong {
            display: -webkit-box;
            overflow: hidden;
            color: #30343b;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.35;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }

        .detail-related-item small {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #969baa;
            font-size: 9px;
        }

        .detail-no-related {
            margin: 0;
            color: #969baa;
            font-size: 11px;
        }

        @media (max-width: 760px) {
            .detail-container {
                width: min(100% - 32px, 560px);
            }

            .detail-hero {
                min-height: 170px;
                padding: 40px 0;
            }

            .detail-hero h1 {
                font-size: 30px;
            }

            .detail-layout {
                grid-template-columns: 1fr;
                gap: 22px;
                padding-top: 20px;
            }

            .detail-cover {
                height: clamp(210px, 55vw, 320px);
            }

            .detail-title {
                font-size: 21px;
            }
        }
    </style>
@endsection
