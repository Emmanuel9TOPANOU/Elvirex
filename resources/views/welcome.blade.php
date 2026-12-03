@extends('layouts.app')

@section('title', 'Agence de Communication Digitale au Bénin | ELVIREX Digital')
@section('meta_description',
    'ELVIREX Digital, agence de communication au Bénin : création de sites web, branding,
    design graphique, marketing digital et gestion des réseaux sociaux.')
@section('og_title', 'ELVIREX Digital | Agence de Communication Digitale au Bénin')
@section('og_description',
    'Création de sites web, branding, design graphique, communication digitale et stratégie de
    communication au Bénin.')

@section('content')

    <main class="mt-24">

        <!-- Hero Section (Contient le H1 SEO unique) -->
        <section id="hero-section"
            class="relative bg-[#F8F9FC] py-16 md:py-24 lg:py-28 overflow-hidden flex items-center min-h-[600px]">
            <div class="container mx-auto px-6 md:px-12 lg:px-20">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

                    <!-- Colonne de gauche : Contenu texte et boutons -->
                    <div class="lg:col-span-7 text-left">

                        <!-- Badge supérieur -->
                        <span
                            class="inline-block bg-[#E5B420] text-white text-xs sm:text-sm font-semibold px-5 py-2 rounded-full mb-6 shadow-sm">
                            Agence de Communication &amp; Média Digital
                        </span>

                        <!-- Balise H1 SEO Unique -->
                        <h1 id="hero-typing-title"
                            class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold text-[#111827] leading-[1.15] tracking-tight mb-6">
                            <span id="typing-part-1"></span><span id="typing-part-2" class="text-[#A21215]"></span>
                            <!-- Texte SEO masqué visuellement ou intégré subtilement si besoin -->
                            <span class="sr-only">Propulsez votre marque avec l'excellence digitale. - Agence de
                                communication digitale au Bénin ELVIREX Digital</span>
                        </h1>

                        <!-- Paragraphe descriptif -->
                        <p class="text-base sm:text-lg text-gray-600 font-normal leading-relaxed mb-8 max-w-screen-2xl">
                            Nous vous aidons à bâtir une présence forte et cohérente, grâce à des solutions de communication
                            qui font grandir votre marque.
                        </p>

                        <!-- Boutons d'action (CTA) -->
                        <div class="flex flex-wrap items-center gap-4">
                            <a href="{{ url('/contact') }}"
                                class="inline-flex items-center justify-center bg-[#A21215] hover:bg-[#850e11] text-white text-sm sm:text-base font-semibold py-3.5 px-7 rounded-md shadow-sm transition-all duration-300">
                                Demander un devis
                            </a>

                            <a href="{{ url('/services') }}"
                                class="inline-flex items-center justify-center bg-transparent border border-[#A21215] text-[#A21215] hover:bg-[#A21215]/5 text-sm sm:text-base font-semibold py-3.5 px-7 rounded-md transition-all duration-300">
                                Découvrir nos services
                            </a>
                        </div>
                    </div>

                    <!-- Colonne de droite : Grille asymétrique des 2 images -->
                    <div class="lg:col-span-5">
                        <div class="grid grid-cols-2 gap-4 sm:gap-5 items-start">

                            <!-- Image 1 (décalée vers le bas) -->
                            <div class="mt-8 sm:mt-12 animate-float-up">
                                <img src="{{ asset('assets/images/img1.png') }}"
                                    alt="Stratégie et création digitale ELVIREX"
                                    class="w-full h-[300px] sm:h-[380px] object-cover rounded-tl-2xl rounded-tr-none rounded-bl-none rounded-br-2xl shadow-md transition-transform duration-500 hover:scale-[1.03]" />
                            </div>

                            <!-- Image 2 (alignée en haut) -->
                            <div class="mb-8 sm:mb-12 animate-float-down">
                                <img src="{{ asset('assets/images/img2.png') }}"
                                    alt="Croissance et communication 360 au Bénin"
                                    class="w-full h-[300px] sm:h-[380px] object-cover rounded-tl-2xl rounded-tr-none rounded-bl-none rounded-br-2xl shadow-md transition-transform duration-500 hover:scale-[1.03]" />
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- Section Qui sommes-nous ? -->
        <section id="about-section" class="relative bg-white py-16 md:py-24 lg:py-28 overflow-hidden">
            <div class="container mx-auto px-6 md:px-12 lg:px-20">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">

                    <!-- Colonne de gauche : Photo d'équipe + Badge 5 Années d'expériences -->
                    <div class="lg:col-span-6 relative">
                        <div class="relative rounded-2xl overflow-visible">
                            <img src="{{ asset('assets/images/img4.png') }}"
                                alt="Équipe Elvirex Communication en réunion stratégique"
                                class="w-full h-auto rounded-2xl shadow-md" />

                            <!-- Badge positionné dans la découpe en bas à droite de l'image -->
                            <div class="absolute bottom-0 right-0 z-10 w-[43%]">
                                <img src="{{ asset('assets/images/img3.png') }}" alt="5 Années d'expériences"
                                    class="block h-auto w-full object-contain" />
                                <span class="sr-only">5 Années d'expériences</span>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne de droite : Présentation, points clés et CTA -->
                    <div class="lg:col-span-6 text-left">

                        <!-- Sous-titre encadré de tirets -->
                        <div class="flex items-center gap-3 mb-3">
                            <span class="h-[1.5px] w-5 bg-[#E5B420]"></span>
                            <span class="text-xs sm:text-sm font-bold tracking-[0.15em] uppercase text-[#E5B420]">
                                QUI SOMMES-NOUS ?
                            </span>
                            <span class="h-[1.5px] w-5 bg-[#E5B420]"></span>
                        </div>

                        <!-- Titre de section (H2 pour garder un seul H1 sur la page) -->
                        <h2
                            class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#111827] leading-[1.18] tracking-tight mb-5">
                            Votre partenaire stratégique pour une communication à fort impact.
                        </h2>

                        <!-- Paragraphe descriptif -->
                        <p class="text-sm sm:text-base text-gray-500 leading-relaxed mb-7">
                            Elvirex Communication accompagne les entreprises et les marques dans leur stratégie, leur
                            identité visuelle et leur développement digital grâce à des solutions créatives et adaptées à
                            leurs ambitions.
                        </p>

                        <!-- Liste des 4 points forts avec icônes à coche -->
                        <ul class="space-y-3.5 mb-8">
                            <li class="flex items-center gap-3.5">
                                <span
                                    class="flex-shrink-0 w-5 h-5 rounded-full bg-[#A21215] text-white flex items-center justify-center">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </span>
                                <span class="text-sm sm:text-base text-gray-600 font-medium">
                                    Communication 360° sur mesure
                                </span>
                            </li>

                            <li class="flex items-center gap-3.5">
                                <span
                                    class="flex-shrink-0 w-5 h-5 rounded-full bg-[#A21215] text-white flex items-center justify-center">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </span>
                                <span class="text-sm sm:text-base text-gray-600 font-medium">
                                    Équipe créative et multidisciplinaire
                                </span>
                            </li>

                            <li class="flex items-center gap-3.5">
                                <span
                                    class="flex-shrink-0 w-5 h-5 rounded-full bg-[#A21215] text-white flex items-center justify-center">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </span>
                                <span class="text-sm sm:text-base text-gray-600 font-medium">
                                    Accompagnement stratégique de proximité
                                </span>
                            </li>

                            <li class="flex items-center gap-3.5">
                                <span
                                    class="flex-shrink-0 w-5 h-5 rounded-full bg-[#A21215] text-white flex items-center justify-center">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </span>
                                <span class="text-sm sm:text-base text-gray-600 font-medium">
                                    Solutions digitales innovantes
                                </span>
                            </li>
                        </ul>

                        <!-- Bouton CTA -->
                        <div>
                            <a href="{{ url('/a-propos') }}"
                                class="inline-flex items-center justify-center bg-[#A21215] hover:bg-[#850e11] text-white text-sm font-semibold py-3.5 px-7 rounded-md shadow-sm transition-all duration-300">
                                En savoir plus sur nous
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- Section Notre Expertise -->
        <section id="expertise-section" class="relative py-20 md:py-28 overflow-hidden bg-[#121212] text-white">

            <!-- Image d'arrière-plan avec filtre sombre -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('assets/images/img5.jpg') }}" alt="Expertise et stratégie digitale Elvirex Communication"
                    class="w-full h-full object-cover object-center opacity-25" />
                <!-- Overlay dégradé pour garantir la lisibilité du texte -->
                <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-black/70 to-black/85"></div>
            </div>

            <!-- Contenu principal -->
            <div class="container mx-auto px-6 md:px-12 lg:px-20 relative z-10">

                <!-- En-tête de section centré -->
                <div class="text-center max-w-3xl mx-auto mb-14 md:mb-16">
                    <div class="inline-flex items-center justify-center gap-3 mb-3">
                        <span class="h-[1.5px] w-5 bg-[#E5B420]"></span>
                        <span class="text-xs sm:text-sm font-bold tracking-[0.18em] uppercase text-[#E5B420]">
                            NOTRE EXPERTISE
                        </span>
                        <span class="h-[1.5px] w-5 bg-[#E5B420]"></span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-bold text-white leading-tight tracking-tight">
                        Des solutions adaptées à vos ambitions
                    </h2>
                </div>

                <!-- Grille des 3 services avec bordures collées sur desktop -->
                <div
                    class="grid grid-cols-1 md:grid-cols-3 border border-white/25 divide-y md:divide-y-0 md:divide-x divide-white/25 bg-black/20 backdrop-blur-[2px]">

                    <!-- Carte 1 : Graphisme & Identité visuelle -->
                    <div
                        class="group p-8 sm:p-10 lg:p-12 text-center flex flex-col items-center transition-all duration-300 hover:bg-white/[0.04]">
                        <!-- Icône Palette (#E5B420) -->
                        <div class="mb-6 text-[#E5B420] transition-transform duration-300 group-hover:scale-110">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 21a9 9 0 1 1 0-18c4.97 0 9 3.582 9 8 0 1.06-.474 2.078-1.318 2.828-.844.75-1.989 1.172-3.182 1.172h-2.5a2 2 0 0 0-1 3.75A1.3 1.3 0 0 1 12 21z" />
                                <circle cx="7.5" cy="10.5" r="1" fill="currentColor" />
                                <circle cx="12" cy="7.5" r="1" fill="currentColor" />
                                <circle cx="16.5" cy="10.5" r="1" fill="currentColor" />
                                <circle cx="8.5" cy="15" r="1" fill="currentColor" />
                            </svg>
                        </div>

                        <h3 class="text-xl sm:text-[22px] font-semibold text-white leading-snug mb-4">
                            Graphisme &amp;<br>Identité visuelle
                        </h3>

                        <p class="text-xs sm:text-sm text-gray-400 leading-relaxed max-w-xs">
                            Création d'identités visuelles percutantes, logos, charte graphique et supports de communication
                            imprimés ou digitaux.
                        </p>
                    </div>

                    <!-- Carte 2 : Création de Sites Web -->
                    <div
                        class="group p-8 sm:p-10 lg:p-12 text-center flex flex-col items-center transition-all duration-300 hover:bg-white/[0.04]">
                        <!-- Icône Écran & Mobile (#E5B420) -->
                        <div class="mb-6 text-[#E5B420] transition-transform duration-300 group-hover:scale-110">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13 17H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v3" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h5M10.5 17v4" />
                                <rect x="15" y="11" width="6" height="10" rx="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.5h.01" />
                            </svg>
                        </div>

                        <h3 class="text-xl sm:text-[22px] font-semibold text-white leading-snug mb-4">
                            Création de Sites<br>Web
                        </h3>

                        <p class="text-xs sm:text-sm text-gray-400 leading-relaxed max-w-xs">
                            Conception de sites vitrines et e-commerce modernes, performants et optimisés pour le
                            référencement Google.
                        </p>
                    </div>

                    <!-- Carte 3 : Conseil & Stratégie de Communication -->
                    <div
                        class="group p-8 sm:p-10 lg:p-12 text-center flex flex-col items-center transition-all duration-300 hover:bg-white/[0.04]">
                        <!-- Icône Ampoule (#A21215 / Rouge vif comme sur la maquette) -->
                        <div class="mb-6 text-[#E11D23] transition-transform duration-300 group-hover:scale-110">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.8 10.65c.62.51 1.05 1.24 1.15 2.05l.15 1.3h5l.15-1.3c.1-.81.53-1.54 1.15-2.05A6 6 0 0 0 12 3z" />
                            </svg>
                        </div>

                        <h3 class="text-xl sm:text-[22px] font-semibold text-white leading-snug mb-4">
                            Conseil &amp; Stratégie<br>de Communication
                        </h3>

                        <p class="text-xs sm:text-sm text-gray-400 leading-relaxed max-w-xs">
                            Nous aidons les entreprises à construire une communication cohérente, efficace et alignée sur
                            leurs objectifs de croissance.
                        </p>
                    </div>

                </div>

                <!-- Bouton CTA centré en bas -->
                <div class="text-center mt-12">
                    <a href="{{ url('/services') }}"
                        class="inline-flex items-center justify-center bg-[#A21215] hover:bg-[#850e11] text-white text-sm font-semibold py-3.5 px-8 rounded-md shadow-lg transition-all duration-300 hover:scale-[1.02]">
                        Voir tous nos services
                    </a>
                </div>

            </div>
        </section>

        <!-- Section Nos Réalisations -->
        <section class="py-16 md:py-24 bg-white overflow-hidden" data-aos="fade-up" data-aos-duration="400">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <!-- En-tête de section -->
                <div class="text-center mb-10 md:mb-12">
                    <div
                        class="text-xs font-semibold tracking-widest uppercase text-[#E5B420] flex items-center justify-center gap-3 mb-3">
                        <span>—</span>
                        <span>NOS REALISATIONS</span>
                        <span>—</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#1A1A1A] tracking-tight">
                        L'excellence à travers nos réalisations
                    </h2>
                </div>

                <!-- Grille des réalisations récentes -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                    @forelse ($projects as $project)
                        <a href="{{ route('portfolio') }}" aria-label="Voir le portfolio : {{ $project->title }}"
                            class="group relative rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-xl transition-all duration-500 aspect-[4/3]">
                            <img src="{{ asset($project->image) }}" alt="{{ $project->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                            <div
                                class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-5 pt-14 text-white">
                                <span
                                    class="text-xs font-semibold uppercase tracking-wider">{{ $project->category }}</span>
                                <h3 class="mt-1 text-lg font-bold">{{ $project->title }}</h3>
                            </div>
                        </a>
                    @empty
                        <p class="col-span-full py-8 text-center text-[#8A8F98]">
                            Aucune réalisation disponible pour le moment.
                        </p>
                    @endforelse
                </div>

                <!-- Bouton d'action centré -->
                <div class="mt-10 md:mt-12 text-center">
                    <a href="{{ route('portfolio') }}"
                        class="inline-flex items-center justify-center px-6 py-3 bg-[#B5141A] text-white text-sm font-semibold rounded-md hover:bg-[#911015] transition-all duration-300 shadow-sm hover:shadow-md">
                        Voir plus de projet
                    </a>
                </div>

            </div>
        </section>

        <!-- Section Pourquoi choisir Elvirex -->
        <section class="py-16 md:py-24 bg-white overflow-hidden" data-aos="fade-up" data-aos-duration="400">
            <div class="max-w-screen-2xl mx-auto px-6 lg:px-8">

                <!-- En-tête centré -->
                <div class="text-center mb-12 md:mb-14">
                    <div
                        class="text-xs font-semibold tracking-widest uppercase text-[#E5B420] flex items-center justify-center gap-3 mb-3">
                        <span>—</span>
                        <span>POURQUOI CHOISIR ELVIREX ?</span>
                        <span>—</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#1A1A1A] tracking-tight">
                        Bien plus qu'un prestataire, votre partenaire de croissance.
                    </h2>
                </div>

                <!-- Grille des 5 arguments (3 en haut, 2 en bas sur desktop) -->
                <div class="grid grid-cols-1 md:grid-cols-6 gap-6">

                    <!-- Carte 1 : Expertise locale & globale -->
                    <div
                        class="md:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-[0_2px_12px_rgba(0,0,0,0.03)] hover:shadow-lg transition-all duration-300 p-6 sm:p-7">
                        <div
                            class="w-10 h-10 rounded-lg bg-[#FCECEC] text-[#CA161A] flex items-center justify-center mb-5">
                            <i class="ph ph-globe text-xl"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#1A1A1A] mb-2.5">
                            Expertise locale &amp; globale
                        </h3>
                        <p class="text-[#8A8F98] text-xs sm:text-sm leading-relaxed">
                            Notre connaissance du marché béninois alliée aux standards internationaux pour des stratégies
                            pertinentes.
                        </p>
                    </div>

                    <!-- Carte 2 : Accompagnement sur mesure -->
                    <div
                        class="md:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-[0_2px_12px_rgba(0,0,0,0.03)] hover:shadow-lg transition-all duration-300 p-6 sm:p-7">
                        <div
                            class="w-10 h-10 rounded-lg bg-[#FCECEC] text-[#CA161A] flex items-center justify-center mb-5">
                            <i class="ph ph-users-three text-xl"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#1A1A1A] mb-2.5">
                            Accompagnement sur mesure
                        </h3>
                        <p class="text-[#8A8F98] text-xs sm:text-sm leading-relaxed">
                            Des solutions adaptées à vos besoins spécifiques et un accompagnement à chaque étape clé de
                            votre projet.
                        </p>
                    </div>

                    <!-- Carte 3 : Créativité & Innovation -->
                    <div
                        class="md:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-[0_2px_12px_rgba(0,0,0,0.03)] hover:shadow-lg transition-all duration-300 p-6 sm:p-7">
                        <div
                            class="w-10 h-10 rounded-lg bg-[#FCECEC] text-[#CA161A] flex items-center justify-center mb-5">
                            <i class="ph ph-sparkle text-xl"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#1A1A1A] mb-2.5">
                            Créativité &amp; Innovation
                        </h3>
                        <p class="text-[#8A8F98] text-xs sm:text-sm leading-relaxed">
                            Des concepts originaux et des visuels percutants pour valoriser votre image et démarquer votre
                            marque.
                        </p>
                    </div>

                    <!-- Carte 4 : Résultats mesurables -->
                    <div
                        class="md:col-span-3 bg-white rounded-2xl border border-gray-100 shadow-[0_2px_12px_rgba(0,0,0,0.03)] hover:shadow-lg transition-all duration-300 p-6 sm:p-7">
                        <div
                            class="w-10 h-10 rounded-lg bg-[#FCECEC] text-[#CA161A] flex items-center justify-center mb-5">
                            <i class="ph ph-trend-up text-xl"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#1A1A1A] mb-2.5">
                            Résultats mesurables
                        </h3>
                        <p class="text-[#8A8F98] text-xs sm:text-sm leading-relaxed">
                            Nous optimisons vos campagnes pour améliorer leurs performances et maximiser leur impact.
                        </p>
                    </div>

                    <!-- Carte 5 : Réactivité & Proximité -->
                    <div
                        class="md:col-span-3 bg-white rounded-2xl border border-gray-100 shadow-[0_2px_12px_rgba(0,0,0,0.03)] hover:shadow-lg transition-all duration-300 p-6 sm:p-7">
                        <div
                            class="w-10 h-10 rounded-lg bg-[#FCECEC] text-[#CA161A] flex items-center justify-center mb-5">
                            <i class="ph ph-headset text-xl"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#1A1A1A] mb-2.5">
                            Réactivité &amp; Proximité
                        </h3>
                        <p class="text-[#8A8F98] text-xs sm:text-sm leading-relaxed">
                            Une équipe disponible, à votre écoute et attentive à vos besoins pour vous garantir un suivi
                            efficace et personnalisé.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <!-- Section Témoignages -->
        <section class="py-16 md:py-24 bg-[#F8F9FC] overflow-hidden" data-aos="fade-up" data-aos-duration="400">
            <div class="max-w-screen-2xl mx-auto px-6 lg:px-8">

                <!-- En-tête centré -->
                <div class="text-center mb-12 md:mb-14">
                    <div
                        class="text-xs font-semibold tracking-widest uppercase text-[#E5B420] flex items-center justify-center gap-3 mb-3">
                        <span>—</span>
                        <span>TÉMOIGNAGES</span>
                        <span>—</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#1A1A1A] tracking-tight">
                        Ils nous font confiance
                    </h2>
                </div>

                @php
                    $testimonials = [
                        [
                            'quote' =>
                                "Elvirex a su transformer notre vision en une stratégie de communication efficace. L'équipe est professionnelle, réactive et très créative.",
                            'name' => 'Dr Philippe GBENOU',
                            'role' => 'DG IDECOO-BENIN',
                            'img' => 'testimonial-1.jpg',
                            'rating' => 4,
                        ],
                        [
                            'quote' =>
                                'Une excellente collaboration du début à la fin. Les résultats obtenus ont largement répondu à nos attentes et renforcé notre visibilité.',
                            'name' => 'Dr Wahabi BALOGOUN',
                            'role' => 'DG VIGNINOU',
                            'img' => 'testimonial-2.jpg',
                            'rating' => 5,
                        ],
                        [
                            'quote' =>
                                'Nous avons particulièrement apprécié leur écoute, leur disponibilité et la qualité des supports réalisés pour notre organisation.',
                            'name' => 'Mme Antoinette AYATODE',
                            'role' => 'DG ASSOVIE-ONG',
                            'img' => 'testimonial-3.jpg',
                            'rating' => 5,
                        ],
                    ];
                @endphp

                <!-- Grille des 3 témoignages -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                    @foreach ($testimonials as $item)
                        <div
                            class="bg-[#FBF8EE] rounded-2xl p-6 sm:p-7 flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                            <div>
                                <!-- Étoiles de notation -->
                                <div class="flex items-center gap-1 text-[#F2B705] mb-4"
                                    aria-label="{{ $item['rating'] }} étoiles sur 5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $item['rating'])
                                            <i class="ph-fill ph-star text-base"></i>
                                        @else
                                            <i class="ph ph-star text-base"></i>
                                        @endif
                                    @endfor
                                </div>

                                <!-- Citation -->
                                <p class="text-[#7A7F87] text-sm leading-relaxed mb-7">
                                    {{ $item['quote'] }}
                                </p>
                            </div>

                            <!-- Auteur -->
                            <div class="flex items-center gap-3.5">
                                <img src="{{ asset('assets/images/' . $item['img']) }}" alt="{{ $item['name'] }}"
                                    class="w-11 h-11 rounded-full object-cover object-top flex-shrink-0" />
                                <div>
                                    <h3 class="text-sm font-bold text-[#1A1A1A] leading-snug">
                                        {{ $item['name'] }}
                                    </h3>
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-[#8A8F98]">
                                        {{ $item['role'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- Section Dernières Nouvelles / Blog -->
        <section class="py-16 md:py-24 bg-white overflow-hidden" data-aos="fade-up" data-aos-duration="400">
            <div class="max-w-screen-2xl mx-auto px-6 lg:px-8">

                <!-- En-tête centré -->
                <div class="text-center mb-12 md:mb-14">
                    <div
                        class="text-xs font-semibold tracking-widest uppercase text-[#E5B420] flex items-center justify-center gap-3 mb-3">
                        <span>—</span>
                        <span>DERNIÈRES NOUVELLES</span>
                        <span>—</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#1A1A1A] tracking-tight">
                        Découvrez nos derniers articles de blog!
                    </h2>
                </div>

                <!-- Grille des articles récents publiés -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                    @forelse ($articles as $article)
                        <article
                            class="group bg-[#FAFAFA] rounded-2xl overflow-hidden flex flex-col transition-all duration-300 hover:shadow-lg">
                            <!-- Visuel + Badge date -->
                            <div class="relative">
                                <a href="{{ route('blog.show', $article->slug) }}"
                                    class="block aspect-[16/10] overflow-hidden">
                                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                </a>

                                @if ($article->created_at)
                                    <div class="relative z-10 -mt-3.5 flex justify-center px-4">
                                        <span
                                            class="inline-flex items-center gap-1.5 bg-[#E5B420] text-white text-xs font-medium px-3.5 py-1 rounded-md shadow-sm">
                                            <i class="ph ph-calendar-blank text-sm"></i>
                                            <span>{{ $article->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}</span>
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Contenu de l'article -->
                            <div class="px-6 pt-4 pb-7 text-center flex-1 flex flex-col justify-between">
                                <div>
                                    <h3
                                        class="text-base sm:text-lg font-bold text-[#1A1A1A] leading-snug mb-3 group-hover:text-[#CA161A] transition-colors">
                                        <a href="{{ route('blog.show', $article->slug) }}">
                                            {{ $article->title }}
                                        </a>
                                    </h3>

                                    <p class="text-[#8A8F98] text-xs sm:text-[13px] leading-relaxed">
                                        {{ Str::limit($article->excerpt, 180) }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full text-center py-8 text-[#8A8F98] text-sm">
                            Aucun article disponible pour le moment.
                        </div>
                    @endforelse
                </div>

            </div>
        </section>




























        <!-- Section CTA Banner -->
        <section id="cta-banner-section"
            class="relative bg-[#0F172A] py-16 md:py-20 overflow-hidden text-center text-white">
            <div class="container mx-auto px-6 md:px-12 lg:px-20 relative z-10">
                <div class="max-w-2xl mx-auto flex flex-col items-center">

                    <!-- Titre de la bannière -->
                    <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-bold text-white leading-tight tracking-tight mb-4">
                        Donnez vie à vos ambitions
                    </h2>

                    <!-- Texte descriptif -->
                    <p class="text-sm sm:text-base text-gray-300 font-normal leading-relaxed mb-8">
                        Vous avez un projet ou souhaitez développer votre visibilité ? Parlons de vos ambitions et
                        construisons ensemble une stratégie adaptée à vos objectifs.
                    </p>

                    <!-- Bouton CTA principal -->
                    <a href="{{ url('/contact') }}"
                        class="inline-flex items-center justify-center bg-[#A21215] hover:bg-[#850e11] text-white text-sm font-semibold py-3.5 px-8 rounded-md shadow-md transition-all duration-300 hover:scale-[1.03]">
                        Demander un devis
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
