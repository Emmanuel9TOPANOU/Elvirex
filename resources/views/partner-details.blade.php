@extends('layouts.app')

@section('title', $emission->name . ' - Elvirex TV')

@section('content')

<main class="mt-24 bg-white">
    <section class="relative min-h-[85vh] flex items-center overflow-hidden bg-black">
        <div class="absolute inset-0 z-0">
            {{-- Image de fond dynamique --}}
            <img src="{{ $emission->image ? asset($emission->image) : asset('assets/images/Elvi_34.jpg') }}" 
                 class="w-full h-full object-cover opacity-40 scale-105" 
                 style="animation: slowZoom 20s infinite alternate;" alt="Background {{ $emission->name }}">
            <div class="absolute inset-0 bg-gradient-to-r from-black via-black/85 to-transparent"></div>
        </div>

        <div class="relative z-20 max-w-7xl mx-auto px-6 w-full py-16">
            <a href="{{ route('partners.list') }}" 
               class="inline-flex items-center space-x-2 text-gray-500 hover:text-red-500 transition-colors mb-10 group">
                <i class="ph ph-arrow-left text-lg group-hover:-translate-x-1 transition-transform"></i>
                <span class="text-[10px] font-black uppercase tracking-[4px]">Retour</span>
            </a>

            <div class="flex flex-col lg:flex-row gap-12 items-center">
                
                <div class="w-full max-w-sm" data-aos="fade-right">
                    <div class="relative bg-white rounded-[1.5rem] overflow-hidden shadow-2xl transition-transform hover:scale-[1.01]">
                        <div class="h-72 overflow-hidden bg-gray-100 flex items-center justify-center">
                            {{-- Image de l'émission --}}
                            <img id="partner-image" src="{{ asset($emission->image) }}" 
                                 class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition-all duration-700"
                                 alt="{{ $emission->name }}">
                        </div>
                        
                        <div class="p-8">
                            <div class="flex items-center justify-between mb-6">
                                {{-- Catégorie --}}
                                <span id="partner-category" class="text-[9px] font-black uppercase tracking-[1.5px] text-red-600 bg-red-50 px-3 py-1 rounded-md">
                                    {{ $emission->category }}
                                </span>
                                <div class="flex items-center text-yellow-500 text-sm font-bold">
                                    <i class="ph ph-star-fill mr-1"></i> 4.8
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mb-8">
                                <div class="border border-gray-100 p-4 rounded-xl text-center">
                                    <p class="text-base font-black text-black">
                                        {{ $emission->experience ?? 'N/A' }}
                                    </p>
                                    <p class="text-[9px] text-gray-400 uppercase font-bold tracking-widest">Durée</p>
                                </div>
                                <div class="border border-gray-100 p-4 rounded-xl text-center">
                                    <p class="text-sm font-black text-black">Officiel</p>
                                    <p class="text-[9px] text-gray-400 uppercase font-bold tracking-widest">Elvirex TV</p>
                                </div>
                            </div>

                            <a href="https://wa.me/22951210097?text=Bonjour,%20je%20souhaite%20en%20savoir%20plus%20sur%20l'emission%20{{ urlencode($emission->name) }}" 
                                    target="_blank"
                                    class="flex items-center justify-center space-x-3 w-full bg-black text-white py-4 rounded-xl font-bold hover:bg-red-600 transition-all shadow-xl">
                                        <i class="ph ph-whatsapp-logo text-xl"></i>
                                        <span class="text-sm uppercase tracking-wider">Partager des retours</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="flex-1 text-white text-center lg:text-left" data-aos="fade-up">
                    <div class="inline-flex items-center space-x-2 bg-white/5 backdrop-blur-xl border border-white/10 px-4 py-2 rounded-lg mb-6">
                        <i class="ph ph-crown text-yellow-500"></i>
                        <span class="text-[10px] font-bold tracking-[2px] uppercase">Exclusivité Elvirex TV</span>
                    </div>
                    
                    {{-- Titre de l'émission --}}
                    <h1 class="text-4xl lg:text-5xl font-black mb-6 leading-tight tracking-tight" id="partner-title-main">
                        {{ $emission->name }}
                    </h1>
                    
                    {{-- Description / Synopsis --}}
                    <div class="text-lg text-gray-400 leading-relaxed max-w-xl mb-10 font-medium prose prose-invert" id="partner-description-short">
                        {!! nl2br(e($emission->description)) !!}
                    </div>

                    {{-- Lecteur Vidéo Intégré si un lien YouTube valide existe --}}
                    @if($emission->reach && (Str::contains($emission->reach, 'youtube.com') || Str::contains($emission->reach, 'youtu.be')))
                        @php
                            // Extraction propre de l'ID vidéo YouTube pour l'iframe
                            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $emission->reach, $match)) {
                                $youtube_id = $match[1];
                            } else {
                                $youtube_id = null;
                            }
                        @endphp

                        @if($youtube_id)
                            <div class="w-full max-w-2xl rounded-2xl overflow-hidden shadow-2xl border border-white/10 bg-black aspect-video mb-10">
                                <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $youtube_id }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                        @endif
                    @endif

                    <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                        <div class="flex items-center space-x-3 bg-white/5 border border-white/10 px-5 py-3 rounded-xl hover:bg-white/10 transition-colors">
                            <i class="ph ph-shield-check text-xl text-blue-400"></i>
                            <span class="text-xs font-bold uppercase tracking-wider">Disponible</span>
                        </div>
                        <div class="flex items-center space-x-3 bg-white/5 border border-white/10 px-5 py-3 rounded-xl hover:bg-white/10 transition-colors">
                            <i class="ph ph-trend-up text-xl text-red-500"></i>
                            <span class="text-xs font-bold uppercase tracking-wider">HD 1080p</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
    @keyframes slowZoom {
        from { transform: scale(1.05); }
        to { transform: scale(1.15); }
    }
</style>

<section class="relative py-12 px-6 overflow-hidden bg-black">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-red-600/30 blur-[80px] rounded-full"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-black text-white mb-4 leading-tight tracking-tighter">
            Prêt à propulser 
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-600">votre marque sur nos antennes ?</span>
        </h2>

        <p class="text-gray-400 text-sm md:text-base font-light max-w-xl mx-auto mb-8 leading-relaxed">
            Contactez notre régie publicitaire dès maintenant pour diffuser vos spots ou sponsoriser cette émission.
        </p>

        <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
            <a href="https://wa.me/22951210097" target="_blank"
            class="group relative inline-flex items-center gap-2 px-6 py-3 bg-white text-black rounded-full font-bold transition-all hover:bg-yellow-500 hover:scale-105 shadow-lg">
                <i class="ph ph-whatsapp-logo text-lg"></i>
                <span class="uppercase tracking-widest text-[10px]">Devenir Annonceur</span>
            </a>

            <a href="{{ route('partners.list') }}" 
            class="inline-flex items-center gap-2 px-6 py-3 border border-white/10 text-white rounded-full font-bold transition-all hover:bg-white/5 hover:border-white/30">
                <i class="ph ph-squares-four text-lg"></i>
                <span class="uppercase tracking-widest text-[10px]">Toutes les Émissions</span>
            </a>
        </div>
    </div>
</section>

@endsection