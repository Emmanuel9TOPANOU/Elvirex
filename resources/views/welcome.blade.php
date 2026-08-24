@extends('layouts.app') 

@section('title', 'Agence de Communication Digitale au Bénin | ELVIREX Digital')
@section('meta_description', 'ELVIREX Digital, agence de communication au Bénin : création de sites web, branding, design graphique, marketing digital et gestion des réseaux sociaux.')
@section('og_title', 'ELVIREX Digital | Agence de Communication Digitale au Bénin')
@section('og_description', 'Création de sites web, branding, design graphique, communication digitale et stratégie de communication au Bénin.')

@section('content')
    
    <main class="mt-24">

        <!-- Hero Carousel Section (Contient le H1 SEO unique) -->
        <section id="hero-carousel" class="relative min-h-[600px] h-[85vh] md:h-[90vh] lg:h-[95vh] flex items-center justify-start overflow-hidden bg-black">
            <div id="image-wrapper" class="absolute inset-0">
                <img id="bg-image" src="{{ asset('assets/images/Elvi_04.jpg') }}"
                     alt="Agence de communication digitale au Bénin ELVIREX Digital"
                     class="absolute inset-0 w-full h-full object-cover opacity-30 transition-all duration-1000 ease-in-out" />
            </div>

            <div id="text-content-container" class="relative z-20 text-white p-4 md:p-12 max-w-4xl ml-4 md:ml-20 text-left">
                
                <span id="slide-tag" class="inline-block border border-yellow-400 text-yellow-300 text-xs font-semibold px-4 py-1.5 mb-4 rounded-lg tracking-wider uppercase">
                    Communication • Digital • Créativité
                </span>

                <!-- Balise H1 SEO Unique avec slogan et sous-titre -->
                <h1 id="slide-title" class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 transition-all duration-700 leading-tight">
                    Votre marque mérite d’être vue, reconnue et mémorisée.
                    <span class="block text-xl sm:text-2xl md:text-3xl text-yellow-400 font-light mt-2">
                        Agence de communication digitale au Bénin
                    </span>
                </h1>

                <p id="slide-text" class="text-base sm:text-lg md:text-xl font-light mb-8 transition-all duration-700 max-w-xl text-gray-200">
                    Stratégie digitale, création de contenu et accompagnement sur mesure pour propulser votre entreprise.
                </p>

                <a href="{{ url('/contact') }}" id="cta-button" class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg shadow-xl transition-all duration-300 hover:scale-105">
                    Demander un devis &rarr;
                </a>
            </div>

            <div id="slide-indicators" class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20"></div>

            <button id="prev-btn" aria-label="Image précédente" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center bg-white/10 hover:bg-white/30 text-white rounded-full z-30 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button id="next-btn" aria-label="Image suivante" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center bg-white/10 hover:bg-white/30 text-white rounded-full z-30 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </section>

        <!-- Presentation Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-6 max-w-7xl text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6 leading-tight" data-aos="fade-up">
                    ELVIREX Digital, votre partenaire en communication au Bénin
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                    Nous combinons créativité, stratégie et technologie pour transformer votre présence sur le web et attirer plus de clients qualifiés vers votre entreprise.
                </p>
            </div>
        </section>

        <!-- Section Services (Étape 3 : Grille de 5 cartes avec H3) -->
        <section class="bg-[#efefef] py-20">
            <div class="container mx-auto px-6 max-w-7xl">

                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6 leading-tight" data-aos="fade-up">
                        Nos services de communication digitale
                    </h2>
                    <p class="text-base text-gray-600 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                        De la stratégie à la réalisation, nous vous accompagnons dans tous vos projets pour booster votre visibilité.
                    </p>
                </div>

                @php
                    $servicesList = [
                        ['title' => 'Création de sites web', 'desc' => 'Conception de sites vitrines et e-commerce modernes, performants et optimisés pour le référencement Google.', 'icon' => 'ph-globe', 'color' => 'bg-blue-600'],
                        ['title' => 'Branding & Design graphique', 'desc' => 'Création d’identités visuelles percutantes, logos, charte graphique et supports de communication imprimés ou digitaux.', 'icon' => 'ph-palette', 'color' => 'bg-fuchsia-500'],
                        ['title' => 'Communication digitale & réseaux sociaux', 'desc' => 'Gestion professionnelle de vos réseaux sociaux (Community Management) et campagnes publicitaires ciblées.', 'icon' => 'ph-users', 'color' => 'bg-yellow-500'],
                        ['title' => 'Stratégie de communication', 'desc' => 'Élaboration de plans de communication globale et conseil stratégique sur-mesure pour votre marque.', 'icon' => 'ph-lightbulb', 'color' => 'bg-purple-600'],
                        ['title' => 'Production de contenus', 'desc' => 'Rédaction web SEO, création de visuels engageants, vidéos promotionnelles et shooting photo professionnel.', 'icon' => 'ph-video-camera', 'color' => 'bg-red-600'],
                    ];
                @endphp

                <!-- Grille interactive de 5 cartes -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-16">
                    @foreach($servicesList as $index => $srv)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}"
                        class="group bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between text-left transition-all duration-500 hover:shadow-xl hover:-translate-y-2">
                        
                        <div>
                            <div class="w-12 h-12 {{ $srv['color'] }} rounded-xl flex items-center justify-center mb-6 shadow-md text-white group-hover:scale-110 transition-transform duration-500">
                                <i class="ph {{ $srv['icon'] }} text-2xl"></i>
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-red-600 transition-colors duration-300">
                                {{ $srv['title'] }}
                            </h3>

                            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                {{ $srv['desc'] }}
                            </p>
                        </div>

                        <a href="{{ url('/services') }}"
                            class="text-red-600 font-bold text-xs flex items-center group/link uppercase tracking-wider mt-auto">
                            En savoir plus
                            <i class="ph ph-arrow-right ml-2 transition-transform duration-300 group-hover/link:translate-x-1"></i>
                        </a>
                    </div>
                    @endforeach
                </div>

                <div class="text-center" data-aos="zoom-in">
                    <a href="{{ url('/services') }}"
                        class="inline-flex items-center px-8 py-3.5 bg-white border-2 border-red-600 text-red-600 font-bold text-sm rounded-xl
                        transition-all duration-300 hover:bg-red-600 hover:text-white hover:shadow-lg focus:outline-none">
                        Découvrir toutes nos offres
                        <i class="ph ph-arrow-square-out ml-2 text-lg"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Section Pourquoi nous choisir ? (Étape 3 : Grille 3x2 avec icônes) -->
        <section class="bg-white py-20">
            <div class="container mx-auto px-6 max-w-7xl">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4" data-aos="fade-up">
                        Pourquoi choisir ELVIREX Digital ?
                    </h2>
                    <div class="w-16 h-1 bg-red-600 mx-auto mb-6 rounded-full" data-aos="zoom-in"></div>
                    <p class="text-base text-gray-600 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                        Des garanties concrètes et une expertise reconnue pour propulser votre entreprise.
                    </p>
                </div>

                @php
                    $arguments = [
                        ['title' => 'Expertise Locale & Globale', 'desc' => 'Une connaissance approfondie du marché béninois alliée aux standards internationaux.', 'icon' => 'ph-globe-hemisphere-west'],
                        ['title' => 'Accompagnement Sur Mesure', 'desc' => 'Chaque projet est unique. Nous créons des stratégies adaptées à vos objectifs précis.', 'icon' => 'ph-user-focus'],
                        ['title' => 'Créativité & Innovation', 'desc' => 'Des visuels percutants et des concepts originaux qui vous démarquent de la concurrence.', 'icon' => 'ph-lightbulb-filament'],
                        ['title' => 'Résultats Mesurables', 'desc' => 'Nous suivons la performance des campagnes pour garantir un retour sur investissement optimal.', 'icon' => 'ph-chart-line-up'],
                        ['title' => 'Réactivité & Proximité', 'desc' => 'Une équipe disponible, à votre écoute et réactive pour répondre à toutes vos urgences.', 'icon' => 'ph-clock-afternoon'],
                        ['title' => 'Solutions Clé en Main', 'desc' => 'De la stratégie à la réalisation finale, nous gérons tout votre écosystème digital.', 'icon' => 'ph-check-circle'],
                    ];
                @endphp

                <!-- Grille 3x2 -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($arguments as $index => $arg)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}"
                        class="p-8 bg-gray-50 rounded-2xl border border-gray-100 hover:bg-white hover:shadow-xl transition-all duration-300">
                        <div class="w-14 h-14 bg-red-600/10 text-red-600 rounded-2xl flex items-center justify-center mb-6 text-3xl">
                            <i class="ph {{ $arg['icon'] }}"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $arg['title'] }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $arg['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section Réalisations -->
        <section class="bg-gray-50 py-20">
            <div class="container mx-auto px-6 max-w-7xl">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-black text-black mb-6" data-aos="fade-up">
                        Nos réalisations
                    </h2>
                    <p class="text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                        Découvrez quelques-uns de nos projets qui ont permis à nos clients d'atteindre leurs objectifs de croissance.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                    @forelse($projects as $index => $project)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 150 }}"
                        class="group relative overflow-hidden rounded-2xl shadow-lg aspect-video">
                        
                        <img src="{{ asset($project->image) }}" 
                            alt="{{ $project->title }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6">
                            <div class="transform translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                                <span class="inline-block text-yellow-500 text-xs font-bold uppercase tracking-[0.2em] mb-2">
                                    {{ $project->category }}
                                </span>
                                <p class="text-white text-base font-bold leading-tight">
                                    {{ $project->title }}
                                </p>
                                <div class="w-10 h-1 bg-red-600 mt-3 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500 delay-200"></div>
                            </div>
                        </div>
                    </div>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <p class="text-gray-500 italic text-lg">Aucun projet n'est disponible pour le moment.</p>
                        </div>
                    @endforelse
                </div>

                <div class="text-center" data-aos="fade-up">
                    <a href="{{ url('/portfolio') }}"
                        class="inline-flex items-center px-10 py-4 bg-red-600 text-white font-bold rounded-full 
                        transition-all duration-300 hover:bg-red-700 hover:shadow-2xl focus:outline-none">
                        Voir tout notre portfolio
                        <i class="ph ph-arrow-right ml-2 text-xl"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Section Processus (Étape 3 : Ligne temporelle / Timeline 01 à 05) -->
        <section class="bg-white py-20">
            <div class="container mx-auto px-6 max-w-7xl">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4" data-aos="fade-up">
                        Comment travaillons-nous ?
                    </h2>
                    <p class="text-gray-600 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                        Une méthodologie claire et structurée en 5 étapes pour garantir la réussite de vos projets.
                    </p>
                </div>

                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Écoute & Analyse', 'desc' => 'Échange approfondi sur vos besoins, vos objectifs et votre marché cible.'],
                        ['num' => '02', 'title' => 'Stratégie & Devis', 'desc' => 'Proposition d’un plan d’action personnalisé et d’une offre budgétaire claire.'],
                        ['num' => '03', 'title' => 'Conception & Création', 'desc' => 'Production des livrables (design, code, contenus) avec validation étape par étape.'],
                        ['num' => '04', 'title' => 'Déploiement & Diffusion', 'desc' => 'Mise en ligne de vos supports et lancement des campagnes de communication.'],
                        ['num' => '05', 'title' => 'Suivi & Optimisation', 'desc' => 'Analyse des résultats et ajustements continus pour maximiser l’impact.'],
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 relative">
                    @foreach($steps as $index => $step)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}" class="relative p-6 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col justify-between">
                        <span class="text-4xl font-black text-red-600/20 mb-4 block">{{ $step['num'] }}</span>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section SEO Local Cotonou / Bénin -->
        <section class="bg-gray-100 py-16">
            <div class="container mx-auto px-6 max-w-7xl text-center">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4" data-aos="fade-up">
                    Agence de communication à Cotonou et au Bénin
                </h2>
                <p class="text-gray-600 max-w-3xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                    Basée à Cotonou, **ELVIREX Digital** accompagne les entreprises, PME et institutions au Bénin ainsi qu’à l’international dans la création de solutions digitales performantes et innovantes.
                </p>
            </div>
        </section>

        <!-- Section FAQ (Étape 3 : Accordéon dynamique) -->
        <section class="bg-white py-20">
            <div class="container mx-auto px-6 max-w-4xl">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4" data-aos="fade-up">
                        Questions fréquentes (FAQ)
                    </h2>
                    <p class="text-gray-600" data-aos="fade-up" data-aos-delay="100">
                        Trouvez rapidement des réponses aux questions les plus posées.
                    </p>
                </div>

                @php
                    $faqs = [
                        [
                            'q' => 'Quels sont les délais pour la création d’un site web ?',
                            'r' => 'Les délais varient selon la complexité : comptez 1 à 2 semaines pour un site vitrine et 3 à 5 semaines pour une plateforme e-commerce ou sur-mesure.'
                        ],
                        [
                            'q' => 'Proposez-vous un accompagnement pour les réseaux sociaux ?',
                            'r' => 'Oui, nos offres de Community Management incluent la création de contenu, le calendrier éditorial, la modération et la gestion de vos campagnes publicitaires Meta & Google.'
                        ],
                        [
                            'q' => 'Comment obtenir un devis pour mon projet ?',
                            'r' => 'Il vous suffit de cliquer sur le bouton "Demander un devis", de remplir le formulaire ou de nous contacter directement via WhatsApp ou téléphone.'
                        ],
                        [
                            'q' => 'Travaillez-vous avec des entreprises hors du Bénin ?',
                            'r' => 'Absolument ! Nous accompagnons de nombreuses entreprises dans la sous-région ouest-africaine et à l’international grâce au travail à distance.'
                        ],
                    ];
                @endphp

                <div class="space-y-4" data-aos="fade-up">
                    @foreach($faqs as $index => $faq)
                    <div class="border border-gray-200 rounded-xl overflow-hidden transition-all duration-200">
                        <button class="faq-toggle w-full flex justify-between items-center p-5 bg-gray-50 hover:bg-gray-100 text-left font-bold text-gray-900">
                            <span>{{ $faq['q'] }}</span>
                            <i class="ph ph-caret-down text-xl transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden p-5 bg-white text-gray-600 border-t border-gray-100 text-sm leading-relaxed">
                            {{ $faq['r'] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA Final -->
        <section class="bg-black py-16 sm:py-20 text-white">
            <div class="max-w-4xl mx-auto text-center px-6">

                <h2 class="text-3xl md:text-4xl font-bold mb-6" data-aos="fade-up">
                    Vous avez un projet ? Parlons-en.
                </h2>

                <p class="text-lg mb-10 text-gray-300 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                    Discutons ensemble de vos besoins et trouvons la solution stratégique adaptée à votre croissance.
                </p>

                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-6" data-aos="zoom-in" data-aos-delay="200">

                    <a href="{{ url('/contact') }}" 
                    class="bg-[#CA161A] text-white font-bold py-4 px-8 rounded-xl 
                            hover:bg-[#b51216] transition-all duration-300 w-full sm:w-auto 
                            flex items-center justify-center space-x-2 text-base hover:scale-105 transform shadow-lg shadow-red-900/20">
                        <span>Faire une demande gratuite</span>
                        <i class="ph ph-arrow-right ml-2 text-xl"></i>
                    </a>

                    <a href="{{ url('/portfolio') }}"
                    class="border-2 border-white text-white font-bold py-4 px-8 rounded-xl 
                            hover:bg-white hover:text-black transition-all duration-300 w-full sm:w-auto text-base hover:scale-105 transform">
                        Nos réalisations
                    </a>

                </div>

            </div>
        </section>

    </main>
    
@endsection

@push('scripts')
    <script src="{{ asset('js/script-index.js') }}"></script>
    
    <script>
        AOS.init();

        // Script JS pour faire fonctionner l'accordéon de la FAQ
        document.querySelectorAll('.faq-toggle').forEach(button => {
            button.addEventListener('click', () => {
                const content = button.nextElementSibling;
                const icon = button.querySelector('i');
                
                content.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            });
        });
    </script>
@endpush