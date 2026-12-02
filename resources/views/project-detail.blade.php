@extends('layouts.app')

@section('title', $project->title . ' | Portfolio Elvirex')

@section('content')
    @php
        $projectLinks = is_array($project->site_links) ? $project->site_links : [];
        $projectUrl = $projectLinks[0] ?? null;
        $results = collect(preg_split('/[\r\n,]+/', $project->results ?? ''))
            ->map(fn($result) => trim($result))
            ->filter();
    @endphp


    <div class="project-detail-page mt-20 md:mt-24">

        <header class="project-detail-heading w-full max-w-none">
            <div class="project-detail-container">
                <h1>Portfolio</h1>
                <nav aria-label="Fil d’Ariane">
                    <a href="{{ url('/') }}">Accueil</a>
                    <span aria-hidden="true">›</span>
                    <a href="{{ route('portfolio') }}">Portfolio</a>
                    <span aria-hidden="true">›</span>
                    <span aria-current="page">{{ $project->title }}</span>
                </nav>
            </div>
        </header>

        <section class="project-detail-container project-detail-main">
            <div class="project-detail-category">{{ $project->category }}</div>
            <div class="project-detail-cover">
                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" fetchpriority="high">
            </div>

            <div class="project-detail-layout">
                <article class="project-detail-content">
                    <h2>À propos du projet</h2>
                    <p class="project-detail-description">{{ $project->description }}</p>

                    @if (is_array($project->features) && count($project->features))
                        <section class="project-detail-section">
                            <h2>Fonctionnalités</h2>
                            <ul class="project-feature-list">
                                @foreach ($project->features as $feature)
                                    <li>
                                        <i class="ph ph-check-circle" aria-hidden="true"></i>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if ($results->isNotEmpty())
                        <section class="project-detail-section">
                            <h2>Résultats clés</h2>
                            <ul class="project-feature-list">
                                @foreach ($results as $result)
                                    <li>
                                        <i class="ph ph-check-circle" aria-hidden="true"></i>
                                        <span>{{ $result }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if ($project->tags)
                        <div class="project-tags" aria-label="Tags du projet">
                            @foreach (explode(',', $project->tags) as $tag)
                                @if (trim($tag) !== '')
                                    <span>{{ trim($tag) }}</span>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </article>

                <aside class="project-detail-sidebar">
                    <section class="project-info-panel">
                        <h2>Détails du projet</h2>
                        <dl>
                            <div>
                                <dt><i class="ph ph-user" aria-hidden="true"></i> Client</dt>
                                <dd>{{ $project->client ?: 'Non renseigné' }}</dd>
                            </div>
                            <div>
                                <dt><i class="ph ph-tag" aria-hidden="true"></i> Catégorie</dt>
                                <dd>{{ $project->category }}</dd>
                            </div>
                            <div>
                                <dt><i class="ph ph-calendar-blank" aria-hidden="true"></i> Date de début</dt>
                                <dd>{{ $project->started_at?->locale('fr')->isoFormat('MMMM YYYY') ?? 'Non renseignée' }}
                                </dd>
                            </div>
                            <div>
                                <dt><i class="ph ph-clock" aria-hidden="true"></i> Durée</dt>
                                <dd>{{ $project->duration ?: 'Non renseignée' }}</dd>
                            </div>
                        </dl>

                        @if ($projectUrl)
                            <a class="project-visit-link" href="{{ $projectUrl }}" target="_blank"
                                rel="noopener noreferrer">
                                Visiter le site du projet
                                <i class="ph ph-arrow-square-out" aria-hidden="true"></i>
                            </a>
                        @endif
                    </section>

                    <section class="project-info-panel project-contact-panel">
                        <h2>Vous avez un projet similaire ?</h2>
                        <p>Parlons de votre besoin et imaginons ensemble une solution adaptée.</p>
                        <a href="{{ route('contact') }}">Demander un devis</a>
                    </section>
                </aside>
            </div>
        </section>
    </div>







    <style>
        .project-detail-page {
            min-height: 70vh;
            background: #fff;
            color: #1f2937;
        }

        .project-detail-container {
    width: min(1440px, calc(100% - 44px));
    margin-inline: auto;
}

        .project-detail-heading {
            display: block;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            padding: 64px 0 56px;
            background: #f8f9fb;
        }

        .project-detail-heading h1 {
            margin: 0 0 10px;
            color: #0b131e;
            font-size: 40px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .project-detail-heading nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            color: #525b68;
            font-size: 13px;
        }

        .project-detail-heading nav a {
            color: inherit;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .project-detail-heading nav a:hover {
            color: #a21215;
        }

        .project-detail-heading nav span[aria-hidden="true"] {
            color: #667085;
            line-height: 1;
        }

        .project-detail-heading nav [aria-current="page"] {
            overflow: hidden;
            color: #df6b6b;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .project-detail-main {
            padding-top: 28px;
            padding-bottom: 48px;
        }

        .project-detail-cover {
            position: relative;
            overflow: hidden;
            aspect-ratio: 2.1 / 1;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: #f3f4f6;
            box-shadow: 0 2px 8px rgb(15 23 42 / 12%);
        }

        .project-detail-cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .project-detail-category {
            display: table;
            margin-bottom: 10px;
            padding: 3px 8px;
            border: 1px solid #fca5a5;
            border-radius: 999px;
            background: #fff;
            color: #b91c1c;
            font-size: 10px;
            line-height: 1.2;
        }

        .project-detail-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(210px, 1fr);
            align-items: start;
            gap: 20px;
            padding: 34px 2px 0;
        }

        .project-detail-content h2,
        .project-info-panel h2 {
            margin: 0 0 9px;
            color: #1f2937;
            font-size: 15px;
            font-weight: 600;
        }

        .project-detail-description,
        .project-contact-panel p {
            margin: 0;
            color: #7b8492;
            font-size: 11px;
            line-height: 1.65;
            white-space: pre-line;
        }

        .project-detail-section {
            margin-top: 20px;
        }

        .project-feature-list {
            display: grid;
            gap: 6px;
            margin: 0;
            padding: 0;
            color: #7b8492;
            font-size: 10px;
            line-height: 1.5;
            list-style: none;
        }

        .project-feature-list li {
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .project-feature-list i {
            flex: 0 0 auto;
            margin-top: 1px;
            color: #e5b420;
            font-size: 13px;
        }

        .project-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 24px;
        }

        .project-tags span {
            padding: 5px 9px;
            border-radius: 999px;
            background: #f3f4f6;
            color: #596273;
            font-size: 11px;
        }

        .project-detail-sidebar {
            display: grid;
            gap: 10px;
        }

        .project-info-panel {
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
        }

        .project-info-panel dl {
            display: grid;
            gap: 9px;
            margin: 0;
        }

        .project-info-panel dl div {
            display: grid;
            grid-template-columns: minmax(70px, .9fr) minmax(0, 1.1fr);
            gap: 5px;
            align-items: start;
            font-size: 10px;
        }

        .project-info-panel dt {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #87909e;
        }

        .project-info-panel dt i {
            font-size: 12px;
        }

        .project-info-panel dd {
            margin: 0;
            color: #374151;
            font-weight: 500;
        }

        .project-visit-link,
        .project-contact-panel a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 14px;
            padding: 9px 10px;
            border-radius: 5px;
            background: #a21215;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: background-color .2s ease;
        }

        .project-visit-link:hover,
        .project-contact-panel a:hover {
            background: #850e11;
        }

        .project-contact-panel p {
            font-size: 10px;
        }

        @media (max-width: 560px) {
            .project-detail-container {
                width: calc(100% - 32px);
            }

            .project-detail-heading {
                padding: 40px 0 36px;
            }

            .project-detail-heading h1 {
                font-size: 30px;
            }

            .project-detail-main {
                padding-top: 22px;
            }

            .project-detail-cover {
                aspect-ratio: 4 / 3;
            }

            .project-detail-layout {
                grid-template-columns: 1fr;
                gap: 22px;
                padding-top: 26px;
            }
        }
    </style>
@endsection
