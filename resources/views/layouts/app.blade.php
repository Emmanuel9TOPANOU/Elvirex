<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Google Search Console Verification -->
    <meta name="google-site-verification" content="pIdYKTKDjkN8tWGgqj1YEHOPh_wZVxUyY7cLKe0jsYA" />

    <!-- Schema.org / Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "ELVIREX Digital",
      "image": "{{ asset('assets/images/logo.png') }}",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Cotonou",
        "addressCountry": "BJ"
      },
      "telephone": "+2290143721865",
      "url": "{{ url('/') }}"
    }
    </script>

    <!-- SEO Meta Tags -->
    <title>@yield('title', 'Agence de Communication Digitale au Bénin | ELVIREX Digital')</title>
    <meta name="description" content="@yield('meta_description', 'ELVIREX Digital, agence de communication au Bénin : création de sites web, branding, design graphique, marketing digital et gestion des réseaux sociaux.')">

    <!-- Open Graph / Facebook / LinkedIn / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', 'ELVIREX Digital | Agence de Communication Digitale au Bénin')">
    <meta property="og:description" content="@yield('og_description', 'Création de sites web, branding, design graphique, communication digitale et stratégie de communication au Bénin.')">
    <meta property="og:image" content="@yield('og_image', asset('assets/images/logo.png'))">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'ELVIREX Digital | Agence de Communication Digitale au Bénin')">
    <meta name="twitter:description" content="@yield('og_description', 'Création de sites web, branding, design graphique, communication digitale et stratégie de communication au Bénin.')">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/images/logo.png'))">

    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}?v={{ time() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>

    <header
        class="flex items-center justify-between p-4 fixed top-0 w-full z-50 bg-white border-b border-gray-200 transition-all duration-300">

        <div class="logo flex items-center">
            <a href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Elvirex Digital" class="h-16 w-auto">
            </a>
        </div>

        <button id="menuBtn" class="md:hidden flex flex-col space-y-1 focus:outline-none" aria-label="Ouvrir le menu">
            <span class="block w-6 h-0.5 bg-black"></span>
            <span class="block w-6 h-0.5 bg-black"></span>
            <span class="block w-6 h-0.5 bg-black"></span>
        </button>

        <div id="sidebar"
            class="fixed top-0 right-0 w-[300px] h-full bg-black transform translate-x-full transition-transform duration-300 ease-in-out z-50">
            <div class="p-6">

                <button id="closeSidebar"
                    class="text-white hover:text-[#CA161A] absolute top-4 right-4 focus:outline-none" aria-label="Fermer le menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <nav class="mt-12">
                    <ul class="flex flex-col space-y-4">
                        @php
                            $activeClassesMobile = 'text-[#CA161A] border-l-4 border-[#CA161A]';
                            $defaultClassesMobile = 'text-white border-l-4 border-transparent hover:border-[#CA161A] hover:text-yellow-600';
                        @endphp

                        <li><a href="{{ url('/') }}"
                                class="font-lora text-lg block pl-3 py-1 transition duration-500 {{ Request::is('/') ? $activeClassesMobile : $defaultClassesMobile }}">Accueil</a>
                        </li>
                        <li><a href="{{ url('/a-propos') }}"
                                class="font-lora text-lg block pl-3 py-1 transition duration-500 {{ Request::is('a-propos*') ? $activeClassesMobile : $defaultClassesMobile }}">A
                                Propos</a></li>
                        <li><a href="{{ url('/services') }}"
                                class="font-lora text-lg block pl-3 py-1 transition duration-500 {{ Request::is('services*') ? $activeClassesMobile : $defaultClassesMobile }}">Services</a>
                        </li>
                        <li><a href="{{ url('/portfolio') }}"
                                class="font-lora text-lg block pl-3 py-1 transition duration-500 {{ Request::is('portfolio*') ? $activeClassesMobile : $defaultClassesMobile }}">Portfolio</a>
                        </li>
                        <li><a href="{{ url('/blog') }}"
                                class="font-lora text-lg block pl-3 py-1 transition duration-500 {{ Request::is('blog*') ? $activeClassesMobile : $defaultClassesMobile }}">Blog</a>
                        </li>
                        <li><a href="{{ route('partners.list') }}"
                                class="font-lora text-lg block pl-3 py-1 transition duration-500 {{ Request::is('espace-pubs*') ? $activeClassesMobile : $defaultClassesMobile }}">Elvirex TV</a>
                        </li>
                        <li><a href="{{ url('/contact') }}"
                                class="font-lora text-lg block pl-3 py-1 transition duration-500 {{ Request::is('contact') ? $activeClassesMobile : $defaultClassesMobile }}">Contact</a>
                        </li>
                    </ul>

                    <a href="{{ url('/contact') }}"
                        class="mt-8 block w-full text-center bg-[#CA161A] rounded text-white font-bold py-3 px-4 text-lg transition duration-300 font-lora hover:bg-red-800 hover:scale-105 transform">
                        Demander un devis
                    </a>
                </nav>
            </div>
        </div>

        <nav id="navMenu" class="hidden md:flex items-center gap-20">

            <ul class="flex items-center gap-6 md:gap-8 text-black font-semibold">
                @php
                    $activeClassesDesktop = 'text-[#CA161A] border-b-2 border-[#CA161A]';
                    $defaultClassesDesktop = 'border-b-2 border-transparent hover:text-yellow-600 hover:border-[#CA161A]';
                @endphp

                <li><a href="{{ url('/') }}"
                        class="font-lora pb-1 transition duration-500 {{ Request::is('/') ? $activeClassesDesktop : $defaultClassesDesktop }}">Accueil</a>
                </li>
                <li><a href="{{ url('/a-propos') }}"
                        class="font-lora pb-1 transition duration-500 {{ Request::is('a-propos*') ? $activeClassesDesktop : $defaultClassesDesktop }}">A
                        Propos</a></li>
                <li><a href="{{ url('/services') }}"
                        class="font-lora pb-1 transition duration-500 {{ Request::is('services*') ? $activeClassesDesktop : $defaultClassesDesktop }}">Services</a>
                </li>
                <li><a href="{{ url('/portfolio') }}"
                        class="font-lora pb-1 transition duration-500 {{ Request::is('portfolio*') ? $activeClassesDesktop : $defaultClassesDesktop }}">Portfolio</a>
                </li>
                <li><a href="{{ url('/blog') }}"
                        class="font-lora pb-1 transition duration-500 {{ Request::is('blog*') ? $activeClassesDesktop : $defaultClassesDesktop }}">Blog</a>
                </li>
                <li><a href="{{ route('partners.list') }}"
                        class="font-lora pb-1 transition duration-500 {{ Request::is('espace-pubs*') ? $activeClassesDesktop : $defaultClassesDesktop }}">Elvirex TV</a>
                </li>
                <li><a href="{{ url('/contact') }}"
                        class="font-lora pb-1 transition duration-500 {{ Request::is('contact') ? $activeClassesDesktop : $defaultClassesDesktop }}">Contact</a>
                </li>
            </ul>

            <a href="{{ url('/contact') }}"
                class="bg-[#CA161A] text-white font-bold font-lora py-3 px-6 text-base rounded transition duration-300 hover:bg-red-800 whitespace-nowrap hover:scale-105 transform">
                Demander un devis
            </a>

        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#0F172A] text-white pt-16 pb-6 px-6 md:px-12">
        <div class="max-w-8xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8">

                <div>
                    <div class="mb-6">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Elvirex Communication"
                            class="h-12 w-auto">
                    </div>
                    <p class="text-gray-400 text-sm mb-6 leading-relaxed max-w-xs">
                        Nous vous faisons gagner du temps en vous accompagnant dans votre stratégie de communication
                        pour booster votre visibilité.
                    </p>
                    <div class="flex space-x-3">
                        @php
                            $socials = [
                                [
                                    'icon' => 'ph-instagram-logo',
                                    'url' => 'https://www.instagram.com/elvirex_communication?igsh=MWJkY2I3eWwyazRraQ==',
                                ],
                                [
                                    'icon' => 'ph-facebook-logo',
                                    'url' => 'https://www.facebook.com/profile.php?id=100081343812802',
                                ],
                                [
                                    'icon' => 'ph-tiktok-logo',
                                    'url' => 'https://www.tiktok.com/@elvirex12?_r=1&_t=ZS-93xwMCUgCt2',
                                ],
                            ];
                        @endphp
                        @foreach ($socials as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center transition-all duration-300 hover:bg-[#CA161A] hover:border-[#CA161A] text-white">
                                <i class="ph {{ $social['icon'] }} text-xl"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <p class="text-[#E5B420] font-bold uppercase tracking-wider text-sm mb-6 border-b-2 border-[#E5B420] inline-block pb-1">
                        Liens Rapides
                    </p>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ url('/') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Accueil</a></li>
                        <li><a href="{{ url('/services') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Services</a></li>
                        <li><a href="{{ url('/portfolio') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Portfolio</a></li>
                        <li><a href="{{ url('/a-propos') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">À propos</a></li>
                        <li><a href="{{ url('/blog') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Blog</a></li>
                        <li><a href="{{ route('partners.list') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Elvirex TV</a></li>
                        <li><a href="{{ url('/contact') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Contact</a></li>
                        
                        @auth
                            @if (auth()->user()->role === 'admin')
                                <li><a href="{{ route('admin.index') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Panel Admin</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>

                <div>
                    <p class="text-[#E5B420] font-bold uppercase tracking-wider text-sm mb-6 border-b-2 border-[#E5B420] inline-block pb-1">
                        Nos Services
                    </p>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ url('/services#community') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Community Management</a></li>
                        <li><a href="{{ url('/services#web') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Création de Site Web</a></li>
                        <li><a href="{{ url('/services#pub') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Publicité Digitale</a></li>
                        <li><a href="{{ url('/services#event') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Événementiel</a></li>
                        <li><a href="{{ url('/services#design') }}" class="text-gray-300 hover:text-[#CA161A] transition-colors">Graphisme</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[#E5B420] font-bold uppercase tracking-wider text-sm mb-6 border-b-2 border-[#E5B420] inline-block pb-1">
                        Contact
                    </p>
                    <ul class="space-y-4 text-sm text-gray-300">
                        <li class="flex items-start">
                            <i class="ph ph-map-pin text-[#CA161A] text-xl mr-3 mt-1"></i>
                            <span>Von fin clôture ITAA, cinquième von à gauche puis première à droite.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="ph ph-phone text-[#CA161A] text-xl mr-3 mt-1"></i>
                            <div>
                                <span class="block font-semibold text-white">+229 01 43 72 18 65</span>
                                <a href="tel:+2290154656673" class="block hover:text-white">+229 01 54 65 66 73</a>
                                <a href="tel:+2290196454393" class="block hover:text-white">+229 01 96 45 43 93</a>
                            </div>
                        </li>
                        <li class="flex items-center">
                            <i class="ph ph-envelope text-[#CA161A] text-xl mr-3"></i>
                            <a href="mailto:elvirex@gmail.com" class="hover:text-white transition-colors">elvirex@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="border-white/10 mt-12 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center text-[10px] md:text-xs text-gray-500 space-y-4 md:space-y-0 uppercase tracking-widest font-medium">
                <div class="text-center md:text-left">
                    &copy; 2026 <span class="text-white">Elvirex Communication</span>. Tous droits réservés.
                </div>
                <div class="flex space-x-6">
                    <a href="{{ url('/mentions-legales') }}" class="hover:text-[#CA161A] transition-colors">Mentions légales</a>
                    <a href="{{ url('/politique-confidentialite') }}" class="hover:text-[#CA161A] transition-colors">Confidentialité</a>
                    <a href="{{ route('admin.index') }}" class="hover:text-[#CA161A] transition-colors">Panel Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <button id="scrollToTopBtn" aria-label="Retour en haut"
        class="fixed bottom-6 right-6 z-50 p-3 bg-[#CA161A] text-white rounded-full shadow-xl 
        transition-all duration-300 opacity-0 pointer-events-none hover:bg-red-800 hover:scale-110 transform">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18">
            </path>
        </svg>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('js/script-nav.js') }}"></script>
    <script src="{{ asset('js/script-modal.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    @stack('scripts')

</body>

</html>