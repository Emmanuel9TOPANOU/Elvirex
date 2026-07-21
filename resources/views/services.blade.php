@extends('layouts.app')

@section('title', 'Nos Services - Elvirex')
{{-- Optionnel: Définit le titre de l'onglet du navigateur --}}

@section('content')

    <main class="mt-24">

        <!-- Section Services -->
        <section
            class="relative h-[50vh] sm:h-[70vh] md:h-[50vh] lg:h-[80vh] bg-cover bg-center text-white flex items-center justify-center p-4"
            style="background-image: url('{{ asset('assets/images/Elvi_46.jpeg') }}');" data-aos-duration="500">

            <div class="absolute inset-0 bg-black opacity-75"></div>

            <div class="relative z-10 text-center px-4">

                <h2 class="text-6xl sm:text-4xl md:text-5xl font-lora font-bold mb-4 sm:mb-2" data-aos="fade-down"
                    data-aos-duration="400">
                    Nos Services
                </h2>

                <p class="text-3xl sm:text-xl md:text-2xl text-yellow-100 font-lora font-light max-w-3xl mx-auto px-2 sm:px-4"
                    data-aos="fade-up" data-aos-delay="900" data-aos-duration="500">
                    Des solutions complètes pour propulser votre communication digitale
                </p>

            </div>


        </section>

        <!-- Section Conseils et Stratégie -->
        <section class="p-8 md:p-12 bg-gray-50" data-aos="fade-right" data-aos-duration="400">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-8 items-center">

                <div class="md:w-1/2 w-full overflow-hidden">
                    <img src="{{ asset('assets/images/Elvi_16.jpg') }}" alt="Gros plan d'un plateau de jeu d'échecs"
                        class="w-full h-auto object-cover shadow-xl transition-transform duration-300 hover:scale-110" />
                </div>

                <div class="md:w-1/2 w-full p-6 bg-white rounded-lg">

                    <div class="flex items-start mb-4">
                        <div
                            class="p-3 bg-yellow-500 rounded-lg mr-4 flex-shrink-0 animate-bounce  transition-all duration-300">
                            <i class="ph ph-lightbulb text-white text-2xl"></i>
                        </div>

                        <h3 class="text-2xl font-bold text-black mt-1">
                            Conseil & Stratégie
                        </h3>
                    </div>

                    <p class="text-[#565252] font-bold font-lora ml-4 mb-6">
                        Nous élaborons des stratégies de communication sur mesure pour atteindre
                        vos objectifs business. Audit, positionnement, plan d'action.
                    </p>

                    <h4 class="text-red-600 font-bold ml-4 font-lora mb-3">
                        Ce que nous proposons
                    </h4>

                    <ul class="space-y-2 ml-4 font-bold mb-8">
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Audit de communication
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Définition de positionnement
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Plan stratégique
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Mesure des performances
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center ml-4 justify-center bg-[#CA161A] hover:bg-red-800 text-white 
                              font-bold py-3 px-8 rounded-md transition duration-300 hover:scale-105 transform shadow-md hover:shadow-lg">
                        Faire une demande
                        <span class="ml-2">→</span>
                    </a>

                </div>
            </div>
        </section>

        <!-- Community managment-->
        <section id="community" class="p-8 md:p-12 bg-white" data-aos="fade-left" data-aos-duration="400">
            <div
                class="max-w-6xl mx-auto flex flex-col md:flex-row gap-8 items-center border-2 border-gray-100 rounded-xl  overflow-hidden">

                <div class="md:w-1/2 w-full p-6 md:p-10">

                    <div class="flex items-start mb-4">
                        <div
                            class="p-3 bg-blue-500 rounded-lg mr-4 flex-shrink-0 animate-bounce transition-all duration-300">
                            <i class="ph ph-users text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl font-bold text-black mt-1">
                            Community Management
                        </h3>
                    </div>

                    <p class="text-[#565252] font-bold font-lora ml-17 mb-6">
                        Gestion professionnelle de vos réseaux sociaux pour développer votre communauté
                        et renforcer votre image de marque.
                    </p>

                    <h4 class="text-red-700 font-bold ml-17 mb-3">
                        Ce que nous proposons
                    </h4>

                    <ul class="space-y-2 ml-17 font-bold mb-8">
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Création de contenu
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Animation quotidienne
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Gestion de la e-réputation
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Reporting mensuel
                        </li>
                    </ul>

                    <a
                        href="{{ route('contact') }}"class="inline-flex items-center justify-center ml-17 bg-red-700 hover:bg-red-800 text-white
                                                  font-semibold py-3 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-md hover:shadow-lg">
                        Faire une demande
                        <span class="ml-2">→</span>
                    </a>

                </div>

                <div class="md:w-1/2 w-full overflow-hidden">
                    <img src="{{ asset('assets/images/Elvi_14.jpeg') }}"
                        alt="Tableau de stratégie avec le mo PLAN au centre"
                        class="w-full h-full object-cover md:rounded-none rounded-b-xl transition-transform duration-300 hover:scale-110" />
                </div>
            </div>
        </section>

        <!-- Publicité digitale-->
        <section id="pub" class="p-8 md:p-12 bg-gray-50" data-aos="fade-right" data-aos-duration="400">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-8 items-center">

                <div class="md:w-1/2 w-full overflow-hidden">
                    <img src="{{ asset('assets/images/Elvi_17.jpg') }}" alt="Gros plan d'un plateau de jeu d'échecs"
                        class="w-full h-auto object-cover shadow-xl transition-transform duration-300 hover:scale-110" />
                </div>

                <div class="md:w-1/2 w-full p-6   bg-white rounded-lg ">

                    <div class="flex items-start mb-4">
                        <div
                            class="p-3 bg-amber-500 rounded-lg mr-4 flex-shrink-0 animate-bounce transition-all duration-300">
                            <i class="ph ph-megaphone text-white text-2xl"></i>
                        </div>

                        <h3 class="text-2xl font-bold text-black mt-1">
                            Publicité digitale
                        </h3>
                    </div>

                    <p class="text-[#565252] font-bold font-lora ml-17 mb-6">
                        Campagnes publicitaires ciblées sur Facebook, Instagram, Google Ads et Linkedln pour maximiser
                        votre ROI.
                    </p>

                    <h4 class="text-red-600 ml-17 font-bold mb-3">
                        Ce que nous proposons
                    </h4>

                    <ul class="space-y-2 font-bold font-lora ml-17 mb-8">
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Facebook & Instagram Ads
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Google Ads
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Linkedln Ads
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Remarketing
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center ml-17 justify-center bg-red-700 hover:bg-red-800 text-white 
                              font-semibold py-3 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-md hover:shadow-lg">
                        Faire une demande
                        <span class="ml-2">→</span>
                    </a>

                </div>
            </div>
        </section>

        <!-- Graphisme et identité visuelle-->
        <section id="design" class="p-8 md:p-12 bg-white" data-aos="fade-left" data-aos-duration="400">
            <div
                class="max-w-6xl mx-auto flex flex-col md:flex-row gap-8 items-center border-2 border-gray-100 rounded-xl  overflow-hidden">

                <div class="md:w-1/2 w-full p-6 md:p-10">

                    <div class="flex items-start mb-4">
                        <div
                            class="p-3 bg-purple-500 rounded-lg mr-4 flex-shrink-0 animate-bounce transition-all duration-300">
                            <i class="ph ph-palette text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl font-bold text-black mt-1">
                            Graphisme et identité visuelle
                        </h3>
                    </div>

                    <p class="text-[#565252] font-bold font-lora ml-17 mb-6">
                        Création d’identités visuelles uniques et percutantes : logos, chartes graphiques, supports
                        print et digitaux.
                    </p>

                    <h4 class="text-red-700 font-bold ml-17 mb-3">
                        Ce que nous proposons
                    </h4>

                    <ul class="space-y-2 ml-17 font-bold mb-8">
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Création de logo
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span>Charte graphique
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Support print
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Design digital
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center ml-17 bg-red-700 hover:bg-red-800 text-white 
                              font-semibold py-3 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-md hover:shadow-lg">
                        Faire une demande
                        <span class="ml-2">→</span>
                    </a>

                </div>

                <div class="md:w-1/2 w-full overflow-hidden">
                    <img src="{{ asset('assets/images/Elvi_48.jpeg') }}"
                        alt="Tableau de stratégie avec le mot PLAN au centre"
                        class="w-full h-full object-cover md:rounded-none rounded-b-xl transition-transform duration-300 hover:scale-110" />
                </div>
            </div>
        </section>

        <!-- Creation de site web -->
        <section id="web" class="p-8 md:p-12 bg-gray-50" data-aos="fade-right" data-aos-duration="400">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-8 items-center">

                <div class="md:w-1/2 w-full overflow-hidden">
                    <img src="{{ asset('assets/images/Elvi_07.jpg') }}" alt="Gros plan d'un plateau de jeu d'échecs"
                        class="w-full h-auto object-cover shadow-xl transition-transform duration-300 hover:scale-110" />
                </div>

                <div class="md:w-1/2 w-full p-6   bg-white rounded-lg ">

                    <div class="flex items-start mb-4">
                        <div
                            class="p-3 bg-lime-600 rounded-lg mr-4 flex-shrink-0 animate-bounce transition-all duration-300">
                            <i class="ph ph-laptop text-white text-2xl"></i>
                        </div>

                        <h3 class="text-2xl font-bold text-black mt-1">
                            Creation de site web
                        </h3>
                    </div>

                    <p class="text-[#565252] font-bold font-lora ml-17 mb-6">
                        Site web modernes, responsifs et optimisés SEO.Du site vitrine à l’e-commerce, nous créons des
                        expériences digitales performantes.
                    </p>

                    <h4 class="text-red-600 ml-17 font-bold mb-3">
                        Ce que nous proposons
                    </h4>

                    <ul class="space-y-2 font-bold font-lora ml-17 mb-8">
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Site vitrine
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> E-commerce
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Application Web
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Optimisation SEO
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center ml-17 justify-center bg-red-700 hover:bg-red-800 text-white 
                              font-semibold py-3 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-md hover:shadow-lg">
                        Faire une demande
                        <span class="ml-2">→</span>
                    </a>

                </div>
            </div>
        </section>

        <!-- Formations -->
        <section class="p-8 md:p-12 bg-white" data-aos="fade-left" data-aos-duration="400">
            <div
                class="max-w-6xl mx-auto flex flex-col md:flex-row gap-8 items-center border-2 border-gray-100 rounded-xl  overflow-hidden">

                <div class="md:w-1/2 w-full p-6 md:p-10">

                    <div class="flex items-start mb-4">
                        <div
                            class="p-3 bg-green-800 rounded-lg mr-4 flex-shrink-0 animate-bounce  transition-all duration-300">
                            <i class="ph ph-graduation-cap text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl font-bold text-black mt-1">
                            Formations
                        </h3>
                    </div>

                    <p class="text-[#565252] font-bold font-lora ml-17 mb-6">
                        Formations sur mesure pour monter en compétences sur les outils digitaux et les stratégies de
                        communication.
                    </p>

                    <h4 class="text-red-700 font-bold ml-17 mb-3">
                        Ce que nous proposons
                    </h4>

                    <ul class="space-y-2 ml-17 font-bold mb-8">
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Réseaux sociaux
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Marketing digital
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Outils Adobe
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Stratégie de contenu
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center ml-17 bg-red-700 hover:bg-red-800 text-white 
                              font-semibold py-3 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-md hover:shadow-lg">
                        Faire une demande
                        <span class="ml-2">→</span>
                    </a>

                </div>

                <div class="md:w-1/2 w-full overflow-hidden">
                    <img src="{{ asset('assets/images/Elvi_11.jpeg') }}"
                        alt="Tableau de stratégie avec le mot PLAN au centre"
                        class="w-full h-full object-cover md:rounded-none rounded-b-xl transition-transform duration-300 hover:scale-110" />
                </div>
            </div>
        </section>

        <!-- Evènementiel -->
        <section id="event" class="p-8 md:p-12 bg-gray-50" data-aos="fade-right" data-aos-duration="500">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-8 items-center">

                <div class="md:w-1/2 w-full overflow-hidden">
                    <img src="{{ asset('assets/images/Elvi_8.jpg') }}" alt="Gros plan d'un plateau de jeu d'échecs"
                        class="w-full h-auto object-cover shadow-xl transition-transform duration-300 hover:scale-110" />
                </div>

                <div class="md:w-1/2 w-full p-6   bg-white rounded-lg ">

                    <div class="flex items-start mb-4">
                        <div
                            class="p-3 bg-amber-800 rounded-lg mr-4 flex-shrink-0 animate-bounce transition-all duration-300">
                            <i class="ph ph-smiley text-white text-2xl"></i>
                        </div>

                        <h3 class="text-2xl font-bold text-black mt-1">
                            Evènementiel
                        </h3>
                    </div>

                    <p class="text-[#565252] font-bold font-lora ml-17 mb-6">
                        Conception et organisation d’evènements corporate : séminaires, lancement de produits, salons
                        professionnels.
                    </p>

                    <h4 class="text-red-600 ml-17 font-bold mb-3">
                        Ce que nous proposons
                    </h4>

                    <ul class="space-y-2 font-bold font-lora ml-17 mb-8">
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Conception d’evènements
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Gestion logistique
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Communication évènementielle
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Animation & Modération
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center ml-17 justify-center bg-red-700 hover:bg-red-800 text-white 
                              font-semibold py-3 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-md hover:shadow-lg">
                        Faire une demande
                        <span class="ml-2">→</span>
                    </a>

                </div>
            </div>
        </section>

        <!-- Recrutement-->
        <section class="p-8 md:p-12 bg-white" data-aos="fade-left" data-aos-duration="400">
            <div
                class="max-w-6xl mx-auto flex flex-col md:flex-row gap-8 items-center border-2 border-gray-100 rounded-xl  overflow-hidden">

                <div class="md:w-1/2 w-full p-6 md:p-10">

                    <div class="flex items-start mb-4">
                        <div class="p-3 bg-black rounded-lg mr-4 flex-shrink-0 animate-bounce transition-all duration-300">
                            <i class="ph ph-briefcase text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl font-bold text-black mt-1">
                            Recrutement
                        </h3>
                    </div>

                    <p class="text-[#565252] font-bold font-lora ml-17 mb-6">
                        Accompagnements dans le recrutement de talents en communication et marketing digital pour
                        renforcer vos équipes.
                    </p>

                    <h4 class="text-red-700 font-bold ml-17 mb-3">
                        Ce que nous proposons
                    </h4>

                    <ul class="space-y-2 ml-17 font-bold mb-8">
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Définition de profil
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Recherche de candidats
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span>Présélection et entretiens
                        </li>
                        <li class="flex items-start text-[#565252]">
                            <span class="text-yellow-600 mr-2 mt-1 flex-shrink-0">→</span> Accompagnement à
                            l’intégration
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center ml-17 bg-red-700 hover:bg-red-800 text-white 
                              font-semibold py-3 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-md hover:shadow-lg">
                        Faire une demande
                        <span class="ml-2">→</span>
                    </a>

                </div>

                <div class="md:w-1/2 w-full overflow-hidden">
                    <img src="{{ asset('assets/images/Elvi_12.jpg') }}"
                        alt="Tableau de stratégie avec le mot PLAN au centre"
                        class="w-full h-full object-cover md:rounded-none rounded-b-xl transition-transform duration-300 hover:scale-110" />
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="bg-black py-16 md:py-24 text-white">
            <div class="max-w-4xl mx-auto text-center px-6" data-aos="zoom-in">

                <h2 class="text-3xl sm:text-3xl md:text-4xl font-black mb-6 tracking-tight">
                    Vous avez un projet en tête ?
                </h2>

                <p class="text-lg md:text-xl mb-10 text-gray-400 font-medium max-w-2xl mx-auto leading-relaxed">
                    Discutons ensemble de vos besoins et trouvons la solution adaptée pour propulser votre entreprise.
                </p>

                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-6">

                    <a href="{{ route('contact') }}"
                        class="bg-[#CA161A] text-white font-bold py-4 px-10 rounded-xl hover:bg-red-700 transition-all duration-300 w-full sm:w-auto flex items-center justify-center space-x-3 text-lg  transform">
                        <span>Faire une demande gratuite</span>
                        <i class="ph ph-arrow-right font-bold"></i>
                    </a>

                    <a href="{{ route('portfolio') }}"
                        class="border-2 border-white/30 text-white font-bold py-4 px-10 rounded-xl hover:bg-white hover:text-black hover:border-white transition-all duration-300 w-full sm:w-auto text-lg hover:scale-105 transform">
                        Nos réalisations
                    </a>

                </div>

            </div>
        </section>



    </main>


@endsection
