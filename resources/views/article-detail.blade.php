@extends('layouts.app')

{{-- On utilise le titre dynamique de l'article pour l'onglet du navigateur --}}
@section('title', $article->title . ' | Blog Elvirex')

@section('content')
<main class="mt-24">
    <section class="relative h-screen md:h-[80vh] bg-cover bg-center text-white flex items-end p-8 sm:p-12 md:p-20"
        style="background-image: url('{{ asset($article->image) }}');" data-aos="zoom-in" data-aos-duration="1500">
        
        <div class="absolute inset-0 bg-black/60 md:bg-black/75"></div>

        <div class="relative z-10 max-w-4xl w-full mx-auto text-left">
            <span class="text-red-500 text-sm font-bold uppercase tracking-widest mb-2 inline-block">
                {{ $article->category }}
            </span>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold font-lora tracking-tight drop-shadow-lg mb-4">
                {{ $article->title }}
            </h1>
            <div class="flex items-center text-base text-gray-300 font-light space-x-4">
                <span class="flex items-center"><i class="ph ph-user-circle mr-2"></i> {{ $article->author }}</span>
                <span class="flex items-center"><i class="ph ph-calendar-blank mr-2"></i> {{ $article->created_at->translatedFormat('d F Y') }}</span>
            </div>
            <a href="{{ route('blog') }}" class="mt-8 inline-flex items-center text-yellow-500 font-semibold hover:text-red-500 transition duration-300">
                <span class="mr-2">←</span> Retour au blog
            </a>
        </div>
    </section>

    <div class="container mx-auto py-12 px-4">
        <div class="max-w-5xl mx-auto bg-gray-50 p-8 md:p-12 lg:p-16 rounded-xl border border-gray-100" data-aos="fade-up">
            <div class="prose prose-xl prose-red max-w-none text-gray-800 leading-relaxed space-y-6">
                {{-- {!! !!} permet d'afficher le HTML si vous utilisez un éditeur riche --}}
                {!! $article->content !!}
            </div>

            <hr class="my-10 border-gray-200">
            
            <div class="flex justify-start">
                <a href="{{ route('blog') }}" class="inline-flex items-center text-lg text-red-600 font-bold hover:text-yellow-700 transition duration-300 transform hover:-translate-x-1">
                    <i class="ph ph-arrow-left text-xl mr-2"></i> Retour à la liste des articles
                </a>
            </div>
        </div>
    </div>

    <section class="py-20 bg-black text-white text-center relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <h2 class="text-3xl sm:text-4xl font-bold mb-6 font-lora tracking-tight">Prêt à booster votre communication ?</h2>
            <p class="text-base sm:text-lg mb-10 text-gray-300 font-lora max-w-2xl mx-auto">
                Discutons ensemble de vos besoins et trouvons la solution adaptée.
            </p>
            <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                <a href="{{ url('/contact') }}" class="bg-[#CA161A] text-white font-bold py-3 px-8 rounded-md hover:bg-[#b51216] transition duration-300 w-full sm:w-auto text-lg transform hover:scale-105 flex items-center justify-center">
                    Faire une demande gratuite <span class="ml-2">&rarr;</span>
                </a>
                <a href="{{ url('/portfolio') }}" class="border-2 border-white text-white font-bold py-3 px-8 rounded-md hover:bg-white hover:text-black transition duration-300 w-full sm:w-auto text-lg transform hover:scale-105">
                    Nos réalisations
                </a>
            </div>
        </div>
    </section>
</main>
@endsection