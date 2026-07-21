@extends('layouts.app')

@section('content')
<main class="mt-24">


  <!-- Section Héro : Chaine Elvirex TV -->
<section class="relative h-[70vh] w-full bg-cover bg-center text-white py-20 flex items-center justify-center" 
         style="background-image: url('{{ asset('assets/images/Elvi_37.jpeg') }}');">
    <div class="absolute inset-0 bg-black opacity-60"></div>
    <div class="relative z-10 max-w-5xl mx-auto text-center px-4">
        <div class="relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold font-lora tracking-wide drop-shadow-lg" data-aos="fade-right">
                Elvirex TV
            </h1>
            <p class="mt-4 text-xl md:text-2xl lg:text-3xl text-yellow-100 font-light" data-aos="fade-left">
                Suivez toutes nos émissions exclusives, reportages et productions publiés directement depuis notre studio.
            </p>
        </div>
    </div>
</section>

    <!-- Section Grille des Émissions -->
    <section class="bg-gray-50 py-10 md:py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-black mb-3" data-aos="fade-up">
                    Nos dernières <span class="text-yellow-500">émissions</span> et programmes
                </h2>
                <p class="text-black max-w-5xl mx-auto">
                    Elvirex Communication vous invite à découvrir ses grilles de programmes. Des contenus vérifiés, enrichissants et de qualité produits au Bénin.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($emissions as $emission)
                    <div class="bg-white rounded-lg shadow-md hover:shadow-xl hover:scale-[1.02] transition duration-300 overflow-hidden group cursor-pointer">
                        <div class="h-40 w-full rounded-t-lg overflow-hidden relative">
                            <img src="{{ asset($emission->image) }}" alt="{{ $emission->name }}"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500 ease-in-out" />
                            <!-- Badge indiquant la nature de la vidéo si disponible (ex: Direct ou Replay) -->
                            <div class="absolute top-2 right-2 bg-red-600 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider animate-pulse">
                                Replay
                            </div>
                        </div>

                        <div class="p-5">
                            <span class="inline-block bg-[#FDDD9B] text-[#FF7F00] px-3 py-1 rounded-lg font-semibold text-xs mb-3 group-hover:bg-[#FF7F00] group-hover:text-white transition duration-300">
                                {{ $emission->category }}
                            </span>

                            <h3 class="text-xl font-bold mb-2 text-black leading-tight group-hover:text-[#FF7F00] transition duration-300">
                                {{ $emission->name }}
                            </h3>

                            <p class="text-black text-sm mb-4 line-clamp-4">
                                {{ $emission->description }}
                            </p>

                            <div class="flex items-center gap-4 text-sm text-black mb-5">
                                <!-- Durée de l'émission ou Nombre de vues (ex-stats_users) -->
                                <span class="flex items-center gap-1">
                                    <i class="ph ph-clock text-base text-[#FF7F00] group-hover:text-black transition duration-300"></i>
                                    {{ $emission->stats_users }}
                                </span>
                                <!-- Date de diffusion ou saison (ex-stats_experience) -->
                                <span class="flex items-center gap-1">
                                    <i class="ph ph-calendar-play text-base text-[#FF7F00] group-hover:text-black transition duration-300"></i>
                                    {{ $emission->stats_experience }}
                                </span>
                            </div>

                            <button class="inline-flex items-center justify-center w-full text-white font-semibold py-2 rounded-lg shadow-lg transition duration-300 detail-button"
                                data-partner-id="{{ $emission->slug }}"
                                style="background: linear-gradient(to right, #FFCE33 0%, #ff3407 100%);">
                                Regarder l'émission <i class="ph ph-play-circle text-base ml-2"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10 text-gray-500 italic">
                        Aucune émission enregistrée pour le moment.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Section Appel à l'action / Interaction -->
    <section class="bg-black py-16 md:py-24 text-white">
        <div class="max-w-4xl mx-auto text-center px-6" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-base mb-6">
                Vous souhaitez participer ou <br class="hidden md:block"> proposer un sujet ?
            </h2>
            <p class="text-lg md:text-xl text-gray-400 font-medium max-w-2xl mx-auto mb-12">
                Rejoignez nos plateaux ou suggérez vos thématiques et bénéficiez de l'audience qu'offre <strong>Elvirex Communication</strong> pour faire entendre votre voix au Bénin.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="{{ route('contact') }}" class="bg-[#CA161A] text-white font-bold py-4 px-10 rounded-xl hover:bg-red-700 transition-all w-full sm:w-auto flex items-center justify-center space-x-3 text-lg shadow-xl">
                    <span>Nous contacter</span>
                    <i class="ph ph-television"></i>
                </a>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/script-pub.js') }}"></script>
@endpush