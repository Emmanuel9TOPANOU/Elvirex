@extends('layouts.app') 

@section('title', 'Accueil | Elvirex Communication') 

@section('content')
    
     <main class="mt-24">

        <!--Hero Carousel Section -->

        <section id="hero-carousel" class="relative min-h-[600px] h-[85vh] md:h-[90vh] lg:h-[95vh] flex items-center justify-start overflow-hidden bg-black">
    <div id="image-wrapper" class="absolute inset-0">
        <img id="bg-image" src="{{ asset('assets/images/Elvi_04.jpg') }}"
             alt="Communication digitale"
             class="absolute inset-0 w-full h-full object-cover opacity-30 transition-all duration-1000 ease-in-out" />
    </div>

    <div id="text-content-container" class="relative z-20 text-white p-4 md:p-12 max-w-4xl ml-4 md:ml-20 text-left">
        
        <span id="slide-tag" class="inline-block border border-yellow-400 text-yellow-300 text-xs font-semibold px-4 py-1.5 mb-4 rounded-lg tracking-wider uppercase">
            Communication • Digital • Créativité
        </span>

        <h1 id="slide-title" class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 transition-all duration-700">
            Donner vie à votre image de marque
        </h1>

        <h2 id="slide-subtitle" class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-light mb-2 text-yellow-500 transition-all duration-700">
            Agence de communication globale du Bénin
        </h2>

        <p id="slide-text" class="text-base sm:text-lg md:text-xl font-light mb-8 transition-all duration-700 max-w-xl">
            Stratégie digitale, création de contenu et accompagnement sur mesure
        </p>

        <a href="{{ url('/contact') }}" id="cta-button" class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg shadow-xl transition-all duration-300 hover:scale-105">
            Demander un devis &rarr;
        </a>
    </div>

    <div id="slide-indicators" class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20"></div>

    <button id="prev-btn" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center bg-white/10 hover:bg-white/30 text-white rounded-full z-30 transition-all">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </button>
    <button id="next-btn" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center bg-white/10 hover:bg-white/30 text-white rounded-full z-30 transition-all">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
    </button>
</section>
       

        <!--Services Section--> 
        <section class="bg-[#efefef] py-24 lg:py-">
            <div class="container mx-auto px-6 max-w-7xl">

                <div class="text-center mb-12 lg:mb-16">
                    

                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mb-6 leading-tight" data-aos="fade-up">
                        Des solutions complètes pour <br class="hidden md:block"> votre <span class="text-yellow-600">communication</span>
                    </h2>
                    
                    <p class="text-base text-gray-600 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                        De la stratégie à la réalisation, nous vous accompagnons dans tous vos projets de communication pour booster votre visibilité.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">

                    @php
                        $services = [
                            ['title' => 'Conseil & Stratégie', 'desc' => 'Élaboration de stratégies de communication sur mesure.', 'icon' => 'ph-lightbulb', 'color' => 'bg-yellow-400'],
                            ['title' => 'Community Management', 'desc' => 'Gestion professionnelle de vos réseaux sociaux.', 'icon' => 'ph-users', 'color' => 'bg-blue-500'],
                            ['title' => 'Publicité & Marketing', 'desc' => 'Campagnes publicitaires performantes et ciblées.', 'icon' => 'ph-megaphone', 'color' => 'bg-purple-500'],
                            ['title' => 'Design Graphique', 'desc' => 'Identité visuelle, logos, supports de communication.', 'icon' => 'ph-palette', 'color' => 'bg-fuchsia-500'],
                        ];
                    @endphp

                    @foreach($services as $index => $service)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}"
                        class="group bg-white rounded-2xl shadow-sm border border-gray-100 p-7 flex flex-col items-start text-left transition-all duration-500 hover:shadow-xl hover:-translate-y-1">
                        
                        <div class="w-12 h-12 {{ $service['color'] }} rounded-xl flex items-center justify-center mb-6 shadow-md shadow-gray-100 group-hover:scale-110 transition-transform duration-500">
                            <i class="ph {{ $service['icon'] }} text-white text-2xl"></i>
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-yellow-600 transition-colors duration-300">
                            {{ $service['title'] }}
                        </h3>

                        <p class="text-gray-500 text-sm leading-relaxed mb-6 flex-grow">
                            {{ $service['desc'] }}
                        </p>

                        <a href="{{ url('/services') }}"
                            class="text-red-600 font-bold text-xs flex items-center group/link uppercase tracking-wider">
                            En savoir plus
                            <i class="ph ph-arrow-right ml-2 transition-transform duration-300 group-hover/link:translate-x-1"></i>
                        </a>
                    </div>
                    @endforeach

                </div>

                <div class="text-center" data-aos="zoom-in" data-aos-duration="600">
                    <a href="{{ url('/services') }}"
                        class="inline-flex items-center px-8 py-3.5 bg-white border-2 border-red-600 text-red-600 font-bold text-sm rounded-xl
                        transition-all duration-300 hover:bg-red-600 hover:text-white hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-red-100">
                        Voir tous nos services
                        <i class="ph ph-arrow-square-out ml-2 text-lg"></i>
                    </a>
                </div>
            </div>
        </section>

        <section class="bg-gray-50 py-20">
            <div class="container mx-auto px-6 max-w-7xl">

                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-3xl lg:text-3xl font-black text-black mb-6" data-aos="fade-up">
                        Nos <span class="text-red-600">réalisations</span> récentes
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
                                <h3 class="text-white text-base font-bold leading-tight">
                                    {{ $project->title }}
                                </h3>
                                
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
                        transition-all duration-300 hover:bg-red-700 hover:shadow-2xl hover:shadow-red-200 focus:outline-none focus:ring-4 focus:ring-red-300 active:scale-95">
                        Voir tout notre portfolio
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>

            </div>
        </section>
        
        <!-- Pourquoi nous choisir ? -->
        <section class="bg-[#f1f2f2] py-16">
            <div class="container mx-auto px-6 max-w-7xl text-center">
                
                <div class="mb-12">
                    <h2 class="text-3xl font-bold text-black mb-4" data-aos="fade-up">
                        Pourquoi <span class="text-yellow-600">nous choisir</span> ?
                    </h2>
                    <div class="w-16 h-1 bg-red-600 mx-auto mb-6 rounded-full" data-aos="zoom-in" data-aos-delay="200"></div>
                    <p class="text-base text-gray-600 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="300">
                        Des valeurs fortes et une méthodologie rigoureuse qui guident chacune de nos actions.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    
                    @php
                        $valeurs = [
                            ['title' => 'Créativité', 'desc' => 'Des idées innovantes qui marquent les esprits durablement.', 'icon' => 'ph-paint-brush-broad'],
                            ['title' => 'Innovation', 'desc' => 'À la pointe des dernières tendances et technologies digitales.', 'icon' => 'ph-rocket-launch'],
                            ['title' => 'Professionnalisme', 'desc' => 'Un accompagnement rigoureux et une qualité d’exécution.', 'icon' => 'ph-briefcase'],
                            ['title' => 'Proximité', 'desc' => 'Une écoute attentive et une réactivité totale pour vos besoins.', 'icon' => 'ph-handshake'],
                        ];
                    @endphp

                    @foreach($valeurs as $index => $valeur)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}"
                        class="group flex flex-col items-center p-6 bg-white rounded-2xl shadow-sm border border-gray-100 transition-all duration-500 hover:shadow-xl hover:-translate-y-2">
                        
                        <div class="relative mb-6">
                            <div class="absolute inset-0 bg-red-600/10 rounded-full scale-0 group-hover:scale-125 transition-transform duration-500 ease-out"></div>
                            
                            <div class="relative w-16 h-16 bg-red-600 text-white rounded-xl flex items-center justify-center shadow-lg transform transition-all duration-500 group-hover:rotate-6">
                                <i class="ph {{ $valeur['icon'] }} text-2xl"></i>
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-black mb-3 transition-colors duration-300 group-hover:text-yellow-600">
                            {{ $valeur['title'] }}
                        </h3>

                        <p class="text-gray-500 text-sm leading-relaxed">
                            {{ $valeur['desc'] }}
                        </p>
                    </div>
                    @endforeach

                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="bg-black py-16 sm:py-20 text-white">
            <div class="max-w-4xl mx-auto text-center px-6">

                <h2 class="text-3xl md:text-4xl font-bold mb-6" data-aos="fade-up">
                    Vous avez un projet en tête ?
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
    </script>
@endpush