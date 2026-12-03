@extends('layouts.app')

@section('title', 'Nos Services - Elvirex')
{{-- Optionnel: Définit le titre de l'onglet du navigateur --}}

@section('content')

    <main class="mt-24">

        <!-- Section Services -->
        <section class="bg-[#F8F9FC] py-16 md:py-24 lg:py-32">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-[#111827] font-sans tracking-tight mb-4">
                    Services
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
                    <span class="text-[#ef4444]">Services</span>
                </nav>
            </div>
        </section>

        <section id="conseil" class="p-8 md:p-12 bg-white" data-aos="fade-right" data-aos-duration="400">
            <div
                class="max-w-screen-2xl mx-auto flex flex-col md:flex-row gap-8 items-center bg-white rounded-2xl  p-4 md:p-6 border border-gray-100">

                <div class="md:w-5/12 w-full overflow-hidden rounded-xl">
                    <img src="{{ asset('assets/images/Elvi_16.jpg') }}" alt="Gros plan d'un plateau de jeu d'échecs"
                        class="w-full h-72 md:h-80 object-cover rounded-xl transition-transform duration-300 hover:scale-110" />
                </div>

                <div class="md:w-7/12 w-full p-4 md:p-6 bg-white rounded-lg">

                    <div class="flex items-center mb-4">
                        <div class="p-3 bg-[#1E1446] rounded-xl mr-4 flex-shrink-0 transition-all duration-300 shadow-sm">
                            <i class="ph ph-lightbulb text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl md:text-2xl font-bold text-[#1A1A1A]">
                            Conseil &amp; Stratégie de Communication
                        </h3>
                    </div>

                    <p class="text-[#565252] font-normal leading-relaxed mb-5">
                        Nous aidons les entreprises à construire une communication cohérente, efficace et alignée sur leurs
                        objectifs de croissance.
                    </p>

                    <h4 class="text-[#B91C1C] font-semibold text-sm md:text-base mb-3">
                        Ce que nous proposons :
                    </h4>

                    <ul class="space-y-1.5 text-sm text-[#4B5563] mb-6">
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Audit de communication
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Élaboration de stratégie de marque
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Plan de communication annuel
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Positionnement et image de marque
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Stratégie de lancement de produits
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Accompagnement en communication
                            institutionnelle
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Conseil en communication de crise
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center bg-[#9E1B1E] hover:bg-[#7F1416] text-white 
                              font-semibold text-sm py-2.5 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-sm hover:shadow-md">
                        Faire une demande
                    </a>

                </div>
            </div>
        </section>

        <!-- Community managment-->
        <section id="community" class="p-8 md:p-12 bg-[#FAFAFA]" data-aos="fade-left" data-aos-duration="400">
            <div class="max-w-screen-2xl mx-auto flex flex-col md:flex-row gap-10 items-center">

                <div class="md:w-1/2 w-full p-2 md:p-4">

                    <div class="flex items-center mb-5">
                        <div class="p-3 bg-[#3F37C9] rounded-xl mr-4 flex-shrink-0 transition-all duration-300">
                            <i class="ph ph-users text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl md:text-2xl font-bold text-[#1A1A1A]">
                            Community Management
                        </h3>
                    </div>

                    <p class="text-[#565252] font-normal leading-relaxed mb-5">
                        Nous développons et animons votre présence sur les réseaux sociaux afin d'engager votre communauté
                        et renforcer votre visibilité.
                    </p>

                    <h4 class="text-[#B91C1C] font-semibold text-sm md:text-base mb-3">
                        Ce que nous proposons :
                    </h4>

                    <ul class="space-y-1.5 text-sm text-[#4B5563] mb-7">
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Gestion des réseaux sociaux
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Création de calendriers éditoriaux
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Rédaction de contenus engageants
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Création de visuels pour les réseaux
                            sociaux
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Animation de communauté
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Modération des commentaires et
                            messages
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Reporting et analyse des performances
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center bg-[#9E1B1E] hover:bg-[#7F1416] text-white
                                                      font-semibold text-sm py-2.5 px-6 rounded-md transition duration-300 hover:scale-105 transform">
                        Faire une demande
                    </a>

                </div>

                <div class="md:w-1/2 w-full overflow-hidden rounded-2xl">
                    <img src="{{ asset('assets/images/Elvi_14.jpeg') }}"
                        alt="Tableau de stratégie avec le mo PLAN au centre"
                        class="w-full h-80 md:h-96 object-cover rounded-2xl transition-transform duration-300 hover:scale-110" />
                </div>
            </div>
        </section>

        <!-- Publicité digitale-->
        <section id="pub" class="p-8 md:p-12 bg-white" data-aos="fade-right" data-aos-duration="400">
            <div
                class="max-w-screen-2xl mx-auto flex flex-col md:flex-row gap-8 items-center bg-white rounded-2xl  p-4 md:p-6 border border-gray-100">

                <div class="md:w-5/12 w-full overflow-hidden rounded-xl">
                    <img src="{{ asset('assets/images/Elvi_17.jpg') }}" alt="Gros plan d'un plateau de jeu d'échecs"
                        class="w-full h-72 md:h-80 object-cover rounded-xl transition-transform duration-300 hover:scale-110" />
                </div>

                <div class="md:w-7/12 w-full p-4 md:p-6 bg-white rounded-lg">

                    <div class="flex items-center mb-4">
                        <div class="p-3 bg-[#1E1446] rounded-xl mr-4 flex-shrink-0 transition-all duration-300 shadow-sm">
                            <i class="ph ph-lightbulb text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl md:text-2xl font-bold text-[#1A1A1A]">
                            Publicité Digitale
                        </h3>
                    </div>

                    <p class="text-[#565252] font-normal leading-relaxed mb-5">
                        Nous mettons en place des campagnes publicitaires ciblées pour attirer de nouveaux clients et
                        maximiser votre retour sur investissement.
                    </p>

                    <h4 class="text-[#B91C1C] font-semibold text-sm md:text-base mb-3">
                        Ce que nous proposons :
                    </h4>

                    <ul class="space-y-1.5 text-sm text-[#4B5563] mb-6">
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Campagnes Facebook Ads
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Campagnes Instagram Ads
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Campagnes Google Ads
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Remarketing publicitaire
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Génération de prospects (leads)
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Optimisation des campagnes
                            institutionnelle
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Analyse et suivi des performances
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center bg-[#9E1B1E] hover:bg-[#7F1416] text-white 
                              font-semibold text-sm py-2.5 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-sm hover:shadow-md">
                        Faire une demande
                    </a>

                </div>
            </div>
        </section>

        <!-- Graphisme et identité visuelle-->
        <section id="design" class="p-8 md:p-12 bg-[#FAFAFA]" data-aos="fade-left" data-aos-duration="400">
            <div class="max-w-screen-2xl mx-auto flex flex-col md:flex-row gap-10 items-center">

                <div class="md:w-1/2 w-full p-2 md:p-4">

                    <div class="flex items-center mb-5">
                        <div class="p-3 bg-[#7C3AED] rounded-xl mr-4 flex-shrink-0 transition-all duration-300">
                            <i class="ph ph-palette text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl md:text-2xl font-bold text-[#1A1A1A]">
                            Graphisme &amp; Identité Visuelle
                        </h3>
                    </div>

                    <p class="text-[#565252] font-normal leading-relaxed mb-5">
                        Nous concevons des identités visuelles fortes qui reflètent les valeurs et la personnalité de votre
                        marque.
                    </p>

                    <h4 class="text-[#B91C1C] font-semibold text-sm md:text-base mb-3">
                        Ce que nous proposons :
                    </h4>

                    <ul class="space-y-1.5 text-sm text-[#4B5563] mb-7">
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Création de logo
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Charte graphique
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Cartes de visite
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Flyers et affiches publicitaires
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Brochures et catalogues
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Supports de communication
                            institutionnelle
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Design pour réseaux sociaux
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center bg-[#9E1B1E] hover:bg-[#7F1416] text-white 
                              font-semibold text-sm py-2.5 px-6 rounded-md transition duration-300 hover:scale-105 transform">
                        Faire une demande
                    </a>

                </div>

                <div class="md:w-1/2 w-full overflow-hidden rounded-2xl">
                    <img src="{{ asset('assets/images/Elvi_48.jpeg') }}"
                        alt="Tableau de stratégie avec le mot PLAN au centre"
                        class="w-full h-80 md:h-96 object-cover rounded-2xl transition-transform duration-300 hover:scale-110" />
                </div>
            </div>
        </section>

        <!-- Creation de site web -->
        <section id="web" class="p-8 md:p-12 bg-white" data-aos="fade-right" data-aos-duration="400">
            <div
                class="max-w-screen-2xl mx-auto flex flex-col md:flex-row gap-8 items-center bg-white rounded-2xl  p-4 md:p-6 border border-gray-100">

                <div class="md:w-5/12 w-full overflow-hidden rounded-xl">
                    <img src="{{ asset('assets/images/Elvi_07.jpg') }}" alt="Gros plan d'un plateau de jeu d'échecs"
                        class="w-full h-72 md:h-80 object-cover rounded-xl transition-transform duration-300 hover:scale-110" />
                </div>

                <div class="md:w-7/12 w-full p-4 md:p-6 bg-white rounded-lg">

                    <div class="flex items-center mb-4">
                        <div class="p-3 bg-[#1D4ED8] rounded-xl mr-4 flex-shrink-0 transition-all duration-300 shadow-sm">
                            <i class="ph ph-laptop text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl md:text-2xl font-bold text-[#1A1A1A]">
                            Création de Sites Web
                        </h3>
                    </div>

                    <p class="text-[#565252] font-normal leading-relaxed mb-5">
                        Nous concevons des sites web modernes, performants et adaptés aux besoins de votre activité.
                    </p>

                    <h4 class="text-[#B91C1C] font-semibold text-sm md:text-base mb-3">
                        Ce que nous proposons :
                    </h4>

                    <ul class="space-y-1.5 text-sm text-[#4B5563] mb-6">
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Site vitrine professionnel
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Site e-commerce
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Landing pages
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Refonte de site web
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Design UX/UI
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Optimisation mobile (responsive)
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Maintenance et mises à jour
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center bg-[#9E1B1E] hover:bg-[#7F1416] text-white 
                              font-semibold text-sm py-2.5 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-sm hover:shadow-md">
                        Faire une demande
                    </a>

                </div>
            </div>
        </section>

        <!-- Formations -->
        <section id="formation" class="p-8 md:p-12 bg-[#FAFAFA]" data-aos="fade-left" data-aos-duration="400">
            <div class="max-w-screen-2xl mx-auto flex flex-col md:flex-row gap-10 items-center">

                <div class="md:w-1/2 w-full p-2 md:p-4">

                    <div class="flex items-center mb-5">
                        <div class="p-3 bg-[#1E1B2E] rounded-xl mr-4 flex-shrink-0 transition-all duration-300">
                            <i class="ph ph-graduation-cap text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl md:text-2xl font-bold text-[#1A1A1A]">
                            Formations
                        </h3>
                    </div>

                    <p class="text-[#565252] font-normal leading-relaxed mb-5">
                        Nous accompagnons les particuliers et les entreprises dans le développement de compétences digitales
                        et professionnelles.
                    </p>

                    <h4 class="text-[#B91C1C] font-semibold text-sm md:text-base mb-3">
                        Ce que nous proposons :
                    </h4>

                    <ul class="space-y-1.5 text-sm text-[#4B5563] mb-7">
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Formation en communication digitale
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Formation en community management
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Formation en marketing digital
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Formation en graphisme
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Formation en création de contenu
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Ateliers pratiques et coaching
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Accompagnement professionnel
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center bg-[#9E1B1E] hover:bg-[#7F1416] text-white 
                              font-semibold text-sm py-2.5 px-6 rounded-md transition duration-300 hover:scale-105 transform">
                        Faire une demande
                    </a>

                </div>

                <div class="md:w-1/2 w-full overflow-hidden rounded-2xl">
                    <img src="{{ asset('assets/images/Elvi_11.jpeg') }}"
                        alt="Tableau de stratégie avec le mot PLAN au centre"
                        class="w-full h-80 md:h-96 object-cover rounded-2xl transition-transform duration-300 hover:scale-110" />
                </div>
            </div>
        </section>

        <!-- Evènementiel -->
        <section id="event" class="p-8 md:p-12 " data-aos="fade-right" data-aos-duration="500">
            <div
                class="max-w-screen-2xl mx-auto flex flex-col md:flex-row gap-8 items-center bg-white rounded-2xl  p-4 md:p-6 border border-gray-100">

                <div class="md:w-5/12 w-full overflow-hidden rounded-xl">
                    <img src="{{ asset('assets/images/Elvi_8.jpg') }}" alt="Gros plan d'un plateau de jeu d'échecs"
                        class="w-full h-72 md:h-80 object-cover rounded-xl transition-transform duration-300 hover:scale-110" />
                </div>

                <div class="md:w-7/12 w-full p-4 md:p-6 bg-white rounded-lg">

                    <div class="flex items-center mb-4">
                        <div class="p-3 bg-[#F59E0B] rounded-xl mr-4 flex-shrink-0 transition-all duration-300 shadow-sm">
                            <i class="ph ph-smiley text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl md:text-2xl font-bold text-[#1A1A1A]">
                            Événementiel
                        </h3>
                    </div>

                    <p class="text-[#565252] font-normal leading-relaxed mb-5">
                        Nous concevons et organisons des événements professionnels qui renforcent la visibilité et l'image
                        de votre organisation.
                    </p>

                    <h4 class="text-[#B91C1C] font-semibold text-sm md:text-base mb-3">
                        Ce que nous proposons :
                    </h4>

                    <ul class="space-y-1.5 text-sm text-[#4B5563] mb-6">
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Organisation de conférences
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Lancement de produits
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Événements d'entreprise
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Séminaires et ateliers
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Gestion logistique
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Couverture média et communication
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Coordination des prestataires
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center bg-[#9E1B1E] hover:bg-[#7F1416] text-white 
                              font-semibold text-sm py-2.5 px-6 rounded-md transition duration-300 hover:scale-105 transform shadow-sm hover:shadow-md">
                        Faire une demande
                    </a>

                </div>
            </div>
        </section>

        <!-- Recrutement-->
        <section id="recrutement" class="p-8 md:p-12 bg-[#FAFAFA]" data-aos="fade-left" data-aos-duration="400">
            <div class="max-w-screen-2xl mx-auto flex flex-col md:flex-row gap-10 items-center">

                <div class="md:w-1/2 w-full p-2 md:p-4">

                    <div class="flex items-center mb-5">
                        <div class="p-3 bg-[#0284C7] rounded-xl mr-4 flex-shrink-0 transition-all duration-300">
                            <i class="ph ph-briefcase text-white text-2xl"></i>
                        </div>

                        <h3 class="text-xl md:text-2xl font-bold text-[#1A1A1A]">
                            Recrutement
                        </h3>
                    </div>

                    <p class="text-[#565252] font-normal leading-relaxed mb-5">
                        Nous aidons les entreprises à identifier et recruter les talents adaptés à leurs besoins.
                    </p>

                    <h4 class="text-[#B91C1C] font-semibold text-sm md:text-base mb-3">
                        Ce que nous proposons :
                    </h4>

                    <ul class="space-y-1.5 text-sm text-[#4B5563] mb-7">
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Diffusion d'offres d'emploi
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Recherche et présélection de
                            candidats
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Entretiens de recrutement
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Évaluation des compétences
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Recrutement de profils digitaux
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Accompagnement RH
                        </li>
                        <li class="flex items-center">
                            <span class="text-[#9CA3AF] mr-2.5 flex-shrink-0">·</span> Conseil en gestion des talents
                        </li>
                    </ul>

                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center bg-[#9E1B1E] hover:bg-[#7F1416] text-white 
                              font-semibold text-sm py-2.5 px-6 rounded-md transition duration-300 hover:scale-105 transform">
                        Faire une demande
                    </a>

                </div>

                <div class="md:w-1/2 w-full overflow-hidden rounded-2xl">
                    <img src="{{ asset('assets/images/Elvi_12.jpg') }}"
                        alt="Tableau de stratégie avec le mot PLAN au centre"
                        class="w-full h-80 md:h-96 object-cover rounded-2xl transition-transform duration-300 hover:scale-110" />
                </div>
            </div>
        </section>

 


    </main>


@endsection
