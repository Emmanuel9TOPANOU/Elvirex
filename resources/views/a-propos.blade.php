@extends('layouts.app')

@section('title', 'À Propos - Notre Histoire et Notre Mission')

@section('content')

    <main class="mt-24">

<section class="relative h-[70vh] md:h-[80vh] lg:h-[85vh] bg-cover bg-center text-white flex items-center justify-center p-4 overflow-hidden"
         style="background-image: url('{{ asset('assets/images/Elvi_47.jpeg') }}');">

    <div class="absolute inset-0 bg-black/75"></div>

    <div class="relative z-10 text-center px-4">
        
        <div class="flex flex-col items-center mb-4" data-aos="fade-down" data-aos-delay="200">
            <span class="font-semibold text-4xl md:text-5xl lg:text-6xl">
                À propos de nous
            </span>
        </div>

        <h2 class="text-lg md:text-xl lg:text-2xl text-yellow-100 font-base max-w-2xl mx-auto leading-relaxed" 
            data-aos="fade-up" data-aos-delay="300">
            Notre agence vous offre des services de communication digitale de haute qualité pour propulser votre image.
        </h2>

    </div>
</section>

        <!-- Contenu principal -->

        <!-- Section Qui sommes-nous ? -->
        <section class="py-16 md:py-24 bg-gray-50 overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16 items-center">

                    <div class="space-y-6" data-aos="fade-right">
                        <div class="inline-block">
                            <h2 class="text-3xl md:text-4xl font-black text-black mb-2">
                                Qui <span class="text-red-600">sommes-nous</span> ?
                            </h2>
                            <div class="w-12 h-1 bg-red-600 rounded-full"></div>
                        </div>

                        <div class="space-y-4 text-gray-800 text-base md:text-lg leading-relaxed font-medium">
                            <p>
                                <strong class="text-[#CA161A] font-bold">ELVIREX COMMUNICATION</strong> est une agence de
                                communication digitale créée en 2015 avec une mission claire :
                                aider les entreprises à se démarquer dans un monde digital en constante évolution.
                            </p>

                            <p>
                                Notre équipe de passionnés combine créativité, expertise
                                technique et vision stratégique pour créer des expériences digitales mémorables
                                qui génèrent des résultats concrets.
                            </p>

                            <p>
                                Avec plus de 10 ans d'expérience et plus de 150 clients satisfaits, nous sommes fiers d'être
                                devenus un acteur majeur de la communication digitale.
                            </p>
                        </div>

                        <div class="pt-4">
                            <a href="{{ url('/contact') }}" 
                                class="inline-flex items-center justify-center px-8 py-4 bg-[#CA161A] text-white text-base font-bold rounded-xl shadow-lg shadow-red-900/20 hover:bg-red-800 transition-all duration-300 transform hover:scale-105">
                                Travaillons ensemble
                                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="relative" data-aos="fade-left">
                        <div class="absolute -top-4 -left-4 w-24 h-24 bg-yellow-500/10 rounded-full -z-10"></div>
                        <img src="{{ asset('assets/images/Elvi_04.jpg') }}" 
                            alt="Équipe de l'agence ELVIREX en réunion"
                            class="w-full h-auto object-cover rounded-2xl shadow-2xl" />
                        <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-red-600/5 rounded-full -z-10"></div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Section state -->
        <section class="w-full">
            <div class="bg-gradient-to-r from-[#CA161A] to-[#E5B420] py-16 md:py-24">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">
                    
                    <div class="text-center mb-16" data-aos="fade-up">
                        <h2 class="text-white text-3xl md:text-4xl font-bold mb-4">
                            Notre expertise en quelques chiffres
                        </h2>
                        <div class="w-16 h-1 bg-white/40 mx-auto rounded-full"></div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-y-12 gap-x-4 text-white text-center">

                        <div class="flex flex-col items-center" data-aos="fade-up" data-aos-delay="100">
                            <div class="flex items-baseline">
                                <p class="text-4xl md:text-5xl font-bold mb-1 counter" data-target="150">0</p>
                                <span class="text-xl font-medium ml-1">+</span>
                            </div>
                            <p class="text-xs md:text-sm font-semibold uppercase tracking-widest opacity-80">Clients satisfaits</p>
                        </div>

                        <div class="flex flex-col items-center" data-aos="fade-up" data-aos-delay="200">
                            <div class="flex items-baseline">
                                <p class="text-4xl md:text-5xl font-bold mb-1 counter" data-target="300">0</p>
                                <span class="text-xl font-medium ml-1">+</span>
                            </div>
                            <p class="text-xs md:text-sm font-semibold uppercase tracking-widest opacity-80">Projets réalisés</p>
                        </div>

                        <div class="flex flex-col items-center" data-aos="fade-up" data-aos-delay="300">
                            <div class="flex items-baseline">
                                <p class="text-4xl md:text-5xl font-bold mb-1 counter" data-target="10">0</p>
                                <span class="text-xl font-medium ml-1">ans</span>
                            </div>
                            <p class="text-xs md:text-sm font-semibold uppercase tracking-widest opacity-80">D'expérience</p>
                        </div>

                        <div class="flex flex-col items-center" data-aos="fade-up" data-aos-delay="400">
                            <div class="flex items-baseline">
                                <p class="text-4xl md:text-5xl font-bold mb-1 counter" data-target="98">0</p>
                                <span class="text-xl font-medium ml-1">%</span>
                            </div>
                            <p class="text-xs md:text-sm font-semibold uppercase tracking-widest opacity-80">Satisfaction</p>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- Section Notre vision et mission -->
        <section class="py-16 md:py-24 bg-[#f1f2f2] overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold text-black mb-4">
                        Nos fondations & <span class="text-yellow-600">ambitions</span>
                    </h2>
                    <div class="w-16 h-1 bg-red-600 mx-auto rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">

                    <div data-aos="fade-right" 
                        class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="flex flex-col sm:flex-row items-start space-y-4 sm:space-y-0 sm:space-x-6">

                            <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-[#CA161A] to-[#8a0f12] shadow-lg shadow-red-900/20 flex items-center justify-center">
                                <i class="ph ph-eye text-white text-3xl"></i>
                            </div>

                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-black mb-3 uppercase tracking-tight">
                                    Notre Vision
                                </h3>
                                <p class="text-gray-700 leading-relaxed font-medium">
                                    Devenir la référence en communication digitale en proposant des solutions
                                    innovantes qui transforment la manière dont les entreprises communiquent avec leur
                                    audience. Nous croyons en un digital <span class="text-[#CA161A]">humain, créatif et performant</span>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div data-aos="fade-left"
                        class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="flex flex-col sm:flex-row items-start space-y-4 sm:space-y-0 sm:space-x-6">

                          <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-[#CA161A] to-[#9b1114] shadow-lg shadow-red-600/20 flex items-center justify-center">
                                <i class="ph ph-target text-white text-3xl"></i>
                            </div>

                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-black mb-3 uppercase tracking-tight">
                                    Notre Mission
                                </h3>
                                <p class="text-gray-700 leading-relaxed font-medium">
                                    Accompagner les entreprises dans leur transformation digitale en leur offrant des
                                    solutions créatives et mesurables. Nous nous engageons à
                                    faire gagner du temps à nos clients tout en <span class="text-[#CA161A]">maximisant l'impact</span> de leur communication.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Section Nos valeurs -->
        <section class="py-16 md:py-24 bg-white" data-aos="fade-up">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-black mb-4 uppercase tracking-tight">
                        Nos <span class="text-[#CA161A]">Valeurs</span>
                    </h2>
                    <div class="w-16 h-1 bg-[#CA161A] mx-auto rounded-full mb-6"></div>
                    <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto font-medium">
                        Des principes qui guident nos actions au quotidien pour votre succès.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                    <div class="group bg-gray-50 p-8 rounded-2xl text-center transition-all duration-300 hover:bg-white hover:shadow-xl hover:-translate-y-2 border border-transparent hover:border-gray-100">
                        <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-[#CA161A] to-[#9b1114] shadow-lg shadow-red-900/20 flex items-center justify-center mb-6 transform group-hover:rotate-6 transition-transform">
                            <i class="ph ph-medal text-white text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-black mb-3">Excellence</h3>
                        <p class="text-gray-600 text-sm leading-relaxed font-medium">
                            Nous nous engageons à fournir les services de la plus haute qualité pour garantir votre satisfaction.
                        </p>
                    </div>

                    <div class="group bg-gray-50 p-8 rounded-2xl text-center transition-all duration-300 hover:bg-white hover:shadow-xl hover:-translate-y-2 border border-transparent hover:border-gray-100">
                        <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-[#CA161A] to-[#9b1114] shadow-lg shadow-red-900/20 flex items-center justify-center mb-6 transform group-hover:rotate-6 transition-transform">
                            <i class="ph ph-heart text-white text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-black mb-3">Passion</h3>
                        <p class="text-gray-600 text-sm leading-relaxed font-medium">
                            Notre passion pour la communication digitale nous pousse à innover constamment pour vous.
                        </p>
                    </div>

                    <div class="group bg-gray-50 p-8 rounded-2xl text-center transition-all duration-300 hover:bg-white hover:shadow-xl hover:-translate-y-2 border border-transparent hover:border-gray-100">
                        <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-[#CA161A] to-[#9b1114] shadow-lg shadow-red-900/20 flex items-center justify-center mb-6 transform group-hover:rotate-6 transition-transform">
                            <i class="ph ph-users-three text-white text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-black mb-3">Collaboration</h3>
                        <p class="text-gray-600 text-sm leading-relaxed font-medium">
                            Nous travaillons main dans la main avec nos clients pour co-créer des solutions sur mesure.
                        </p>
                    </div>

                    <div class="group bg-gray-50 p-8 rounded-2xl text-center transition-all duration-300 hover:bg-white hover:shadow-xl hover:-translate-y-2 border border-transparent hover:border-gray-100">
                        <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-[#CA161A] to-[#9b1114] shadow-lg shadow-red-900/20 flex items-center justify-center mb-6 transform group-hover:rotate-6 transition-transform">
                            <i class="ph ph-chart-line-up text-white text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-black mb-3">Performance</h3>
                        <p class="text-gray-600 text-sm leading-relaxed font-medium">
                            Des résultats mesurables et un retour sur investissement optimal pour chaque projet engagé.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Section Notre équipe -->
        <section class="py-12 md:py-16 bg-[#f1f2f2]" data-aos="fade-up">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="text-center mb-10 md:mb-12">
                    <h2 class="text-3xl md:text-4xl font-black text-black mb-3 uppercase tracking-tighter">
                        Notre <span class="text-yellow-600">Équipe</span>
                    </h2>
                    <div class="w-12 h-1 bg-[#CA161A] mx-auto rounded-full mb-4"></div>
                    <p class="text-gray-600 max-w-xl mx-auto font-medium">
                        Des experts passionnés dévoués à la réussite de votre stratégie digitale.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                    @php
                        $team = [
                            ['name' => ' Mr ASSOGBA Clétus', 'role' => 'Directeur Général', 'img' => 'Elvi_42.jpg'],
                            ['name' => 'Mr  SAGUI N. Carlos', 'role' => 'UI/UX Designer', 'img' => 'Elvi_24.jpg'],
                            ['name' => 'Mme Warépia WANKOU', 'role' => 'Chargée des Ressources Humaines', 'img' => 'Elvi_25.jpg'],
                            ['name' => 'Mr TOPANOU Emmanuel', 'role' => 'Développeur Web', 'img' => 'Elvi_13.jpg'],
                             ['name' => 'Mme SOLEDJI Justine Hélène', 'role' => 'Sécretaire de Direction', 'img' => 'Elvi_44.jpeg'],
                        ];
                    @endphp

                    @foreach($team as $member)
                    <div class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100">
                        <div class="relative aspect-[4/5] overflow-hidden">
                            <img src="{{ asset('assets/images/' . $member['img']) }}" 
                                alt="{{ $member['name'] }}"
                                class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700" />
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                                <div class="flex space-x-3">
                                    
                                </div>
                            </div>
                        </div>

                        <div class="p-5 text-center bg-white">
                            <h3 class="text-lg font-bold text-black mb-1">
                                {{ $member['name'] }}
                            </h3>
                            <p class="text-sm font-bold text-[#CA161A] uppercase tracking-wider">
                                {{ $member['role'] }}
                            </p>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </section>


        <!-- CTA -->
        <section class="bg-black py-16 md:py-24 text-white overflow-hidden">
            <div class="max-w-4xl mx-auto text-center px-6" data-aos="zoom-in">

                <h2 class="text-3xl sm:text-3xl md:text-4xl font-black mb-6 tracking-tight">
                    Vous avez un projet en tête ?
                </h2>

                <p class="text-lg md:text-xl mb-10 text-gray-400 font-medium max-w-2xl mx-auto leading-relaxed">
                    Discutons ensemble de vos besoins et trouvons la solution digitale adaptée pour propulser votre entreprise.
                </p>

                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-6">

                    <a href="{{ url('/contact') }}" 
                    class="bg-[#CA161A] text-white font-bold py-4 px-10 rounded-xl hover:bg-red-700 transition-all duration-300 w-full sm:w-auto flex items-center justify-center space-x-3 text-lg shadow-lg shadow-red-900/20 hover:scale-105 transform">
                        <span>Faire une demande gratuite</span>
                        <i class="ph ph-arrow-right font-bold"></i>
                    </a>

                    <a href="{{ url('/realisations') }}"
                    class="border-2 border-white/30 text-white font-bold py-4 px-10 rounded-xl hover:bg-white hover:text-black hover:border-white transition-all duration-300 w-full sm:w-auto text-lg hover:scale-105 transform">
                        Nos réalisations
                    </a>

                </div>

            </div>
        </section>


      



    </main>

@endsection

@push('scripts')
    <script src="{{ asset('js/script-a propos.js') }}"></script>
    
  
@endpush