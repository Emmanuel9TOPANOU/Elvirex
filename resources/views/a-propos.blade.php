@extends('layouts.app')

@section('title', 'À Propos - Notre Histoire et Notre Mission')

@section('content')

    <main class="mt-24">

        <section class="bg-[#F8F9FC] py-16 md:py-24 lg:py-32">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-[#111827] font-sans tracking-tight mb-4">
                    À Propos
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
                    <span class="text-[#ef4444]">À Propos</span>
                </nav>
            </div>
        </section>

        <!-- Section Qui sommes-nous ? -->
        <section class="py-16 md:py-24 bg-white overflow-hidden">
            <div class="max-w-8xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16 items-center">

                    <div class="space-y-6" data-aos="fade-right">
                        <div class="text-xs font-semibold tracking-widest uppercase text-[#E5B420] flex items-center gap-2">
                            <span>—</span>
                            <span>EN SAVOIR PLUS</span>
                            <span>—</span>
                        </div>

                        <h2 class="text-3xl md:text-4xl font-bold text-[#1A1A1A] leading-tight">
                            Donner du pouvoir à votre marque dans l'univers numérique
                        </h2>

                        <p class="text-[#6B7280] text-sm md:text-base leading-relaxed">
                            Plus qu'une agence de communication, nous sommes un partenaire de croissance qui aide les
                            entreprises à renforcer leur présence, valoriser leur image et atteindre leurs objectifs.
                        </p>

                        <div class="space-y-5 pt-2">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#CA161A] border border-red-200 text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="ph ph-target text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-[#1A1A1A] mb-1">
                                        Notre mission
                                    </h3>
                                    <p class="text-[#6B7280] text-sm leading-relaxed">
                                        Accompagner les entreprises, institutions et entrepreneurs dans la valorisation de
                                        leur image grâce à des solutions de communication créatives. Nous les aidons à
                                        renforcer leur visibilité, leur crédibilité et leur croissance.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#CA161A] border border-red-200 text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="ph ph-binoculars text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-[#1A1A1A] mb-1">
                                        Notre vision
                                    </h3>
                                    <p class="text-[#6B7280] text-sm leading-relaxed">
                                        Devenir une référence incontournable de la communication et du digital en Afrique.
                                        Nous ambitionnons de bâtir des marques fortes, innovantes et durables capables de
                                        rayonner dans l'univers numérique.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <a href="{{ url('/contact') }}"
                                class="inline-flex items-center justify-center px-6 py-3 bg-[#9E1B1E] text-white text-sm font-semibold rounded-md hover:bg-[#7F1416] transition-all duration-300 transform hover:scale-105">
                                Travaillons ensemble
                                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="relative" data-aos="fade-left">
                        <div class="relative rounded-3xl overflow-hidden bg-white p-2">
                            <img src="{{ asset('assets/images/Elvi_04.jpg') }}" alt="Équipe de l'agence ELVIREX en réunion"
                                class="w-full h-auto object-cover rounded-2xl" />
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Section state-->
        <section class="relative bg-[#C8161D] py-16 md:py-20 overflow-hidden text-white" data-aos="fade-up">
            <!-- Arche semi-circulaire en arrière-plan (Ellipse 10) -->
            <div aria-hidden="true"
                class="pointer-events-none absolute left-1/2 -translate-x-1/2 top-8 md:top-10 w-[135%] sm:w-[115%] md:w-[92%] max-w-6xl h-[520px] rounded-t-full bg-[#B5141A]/75">
            </div>

            <div class="relative z-10 max-w-8xl mx-auto px-6 lg:px-8 text-center">
                <!-- Sous-titre doré -->
                <div
                    class="text-xs font-semibold tracking-widest uppercase text-[#E5B420] flex items-center justify-center gap-3 mb-3">
                    <span>—</span>
                    <span>NOTRE REUSSITE</span>
                    <span>—</span>
                </div>

                <!-- Titre principal -->
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-12 md:mb-14">
                    L'excellence mesurée par les résultats
                </h2>

                <!-- Grille des statistiques -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-10 md:gap-8 max-w-8xl mx-auto">
                    <div>
                        <div class="text-4xl md:text-5xl font-extrabold text-white mb-2">
                            50+
                        </div>
                        <p class="text-sm md:text-base text-white/90 font-normal">
                            Clients accompagnés
                        </p>
                    </div>

                    <div>
                        <div class="text-4xl md:text-5xl font-extrabold text-white mb-2">
                            100+
                        </div>
                        <p class="text-sm md:text-base text-white/90 font-normal">
                            Projets réalisés
                        </p>
                    </div>

                    <div>
                        <div class="text-4xl md:text-5xl font-extrabold text-white mb-2">
                            95%
                        </div>
                        <p class="text-sm md:text-base text-white/90 font-normal">
                            Taux de satisfaction
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Nos Valeurs -->
        <section class="py-16 md:py-24 bg-white overflow-hidden" data-aos="fade-up" data-aos-duration="400">
            <div class="max-w-8xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-14 items-center">

                    <!-- Colonne gauche : Image avec encadrement doré (img7.png & img8.png) -->
                    <div class="relative mx-auto w-full max-w-[580px] px-6 pt-6 pb-5" data-aos="fade-right">
                        <!-- Cadre contour doré supérieur gauche -->
                        <img src="{{ asset('assets/images/img8.png') }}" alt="" aria-hidden="true"
                            class="pointer-events-none absolute top-3 left-3 w-44 h-44 md:w-52 md:h-52 object-contain z-10" />

                        <!-- Accent doré arrondi inférieur droit -->
                        <img src="{{ asset('assets/images/img7.png') }}" alt="" aria-hidden="true"
                            class="pointer-events-none absolute bottom-2 right-3 w-32 h-32 md:w-40 md:h-40 object-contain z-10" />

                        <!-- Photo principale -->
                        <div class="relative z-20 rounded-2xl overflow-hidden">
                            <img src="{{ asset('assets/images/Elvi_04.jpg') }}"
                                alt="Équipe d'Elvirex Communication en réunion"
                                class="w-full h-[360px] sm:h-[390px] md:h-[430px] object-cover rounded-2xl" />
                        </div>
                    </div>

                    <!-- Colonne droite : Valeurs & Engagement -->
                    <div class="space-y-5" data-aos="fade-left">
                        <div>
                            <div
                                class="text-xs font-semibold tracking-widest uppercase text-[#F5AF00] flex items-center gap-2 mb-3">
                                <span class="text-[#F5AF00]">—</span>
                                <span>NOS VALEURS</span>
                                <span class="text-[#F5AF00]">—</span>
                            </div>

                            <h2 class="text-3xl md:text-4xl font-bold text-[#1A1A1A] leading-tight mb-3">
                                Nos valeurs, notre engagement
                            </h2>

                            <p class="text-[#8A8F98] text-sm md:text-[15px] leading-relaxed max-w-[500px]">
                                Chez Elvirex Communication, nos valeurs guident chacune de nos actions et renforcent la
                                confiance de nos clients au quotidien.
                            </p>
                        </div>

                        <div class="space-y-4 pt-1">
                            <!-- Créativité -->
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#CA161A] text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="ph ph-lightbulb text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-[#1A1A1A] mb-0.5">
                                        Créativité
                                    </h3>
                                    <p class="text-[#6B7280] text-xs md:text-sm leading-relaxed">
                                        Nous imaginons des idées originales et des solutions sur mesure pour donner vie aux
                                        ambitions de nos clients.
                                    </p>
                                </div>
                            </div>

                            <!-- Innovation -->
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#CA161A] text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="ph ph-rocket-launch text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-[#1A1A1A] mb-0.5">
                                        Innovation
                                    </h3>
                                    <p class="text-[#6B7280] text-xs md:text-sm leading-relaxed">
                                        Nous adoptons les meilleures pratiques et les outils performants pour répondre aux
                                        défis d'un monde en évolution.
                                    </p>
                                </div>
                            </div>

                            <!-- Professionnalisme -->
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#CA161A] text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="ph ph-briefcase text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-[#1A1A1A] mb-0.5">
                                        Professionnalisme
                                    </h3>
                                    <p class="text-[#6B7280] text-xs md:text-sm leading-relaxed">
                                        Nous nous engageons à fournir un travail rigoureux, fiable et de qualité à chaque
                                        étape de nos collaborations.
                                    </p>
                                </div>
                            </div>

                            <!-- Proximité -->
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-8 h-8 rounded-full bg-[#CA161A] text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="ph ph-handshake text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-[#1A1A1A] mb-0.5">
                                        Proximité
                                    </h3>
                                    <p class="text-[#6B7280] text-xs md:text-sm leading-relaxed">
                                        Nous construisons des relations durables basées sur l'écoute, la confiance et
                                        l'accompagnement de nos clients.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>



        <!-- Section Notre équipe -->
        <section class="py-14 md:py-20 bg-[#FAFAFA]" data-aos="fade-up">
            <div class="max-w-8xl mx-auto px-6 lg:px-8">

                <div class="text-center mb-12 md:mb-14">
                    <div
                        class="text-xs font-semibold tracking-widest uppercase text-[#E5B420] flex items-center justify-center gap-3 mb-3">
                        <span>—</span>
                        <span>MEMBRE DE L'ÉQUIPE</span>
                        <span>—</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#1A1A1A] tracking-tight">
                        Les esprits créatifs derrières Elvirex
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                    @php
                        $team = [
                            ['name' => 'Mr Clétus ASSOGBA', 'role' => 'Directeur Général', 'img' => 'Elvi_42.jpg'],
                            [
                                'name' => 'Mme Warépia WANKOU',
                                'role' => 'Resp. Ressources Humaines',
                                'img' => 'Elvi_25.jpg',
                            ],
                            ['name' => 'Mr Carlos SAGUI', 'role' => 'UX/UI Designer', 'img' => 'Elvi_24.jpg'],
                            ['name' => 'Mr Emmanuel TOPANOU', 'role' => 'Développeur Web', 'img' => 'Elvi_13.jpg'],
                            [
                                'name' => 'Mme SOLEDJI Justine Hélène',
                                'role' => 'Sécretaire de Direction',
                                'img' => 'Elvi_44.jpeg',
                            ],
                        ];
                    @endphp

                    @foreach ($team as $member)
                        <div
                            class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100">
                            <div class="relative aspect-[4/4.3] overflow-hidden">
                                <img src="{{ asset('assets/images/' . $member['img']) }}" alt="{{ $member['name'] }}"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition-all duration-700" />

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                                    <div class="flex space-x-3">

                                    </div>
                                </div>
                            </div>

                            <div class="py-5 px-4 text-center bg-white">
                                <h3 class="text-base md:text-lg font-bold text-[#1A1A1A] mb-1">
                                    {{ $member['name'] }}
                                </h3>
                                <p class="text-xs md:text-sm font-medium text-[#CA161A]">
                                    {{ $member['role'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>







    </main>

@endsection

@push('scripts')
    <script src="{{ asset('js/script-a propos.js') }}"></script>
@endpush
