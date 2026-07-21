@extends('layouts.app')

@section('title', 'Notre Blog - Actualités et Conseils')

@section('content')
    <main class="mt-24">


        <section
            class="relative h-[70vh] bg-cover bg-center text-white flex items-center justify-center p-4 animate-ken-burns"
            style="background-image: url('{{ asset('assets/images/Elvi_09.jpeg') }}');" data-aos="zoom-in"
            data-aos-duration="1500">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="relative z-10 text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold font-lora tracking-wide drop-shadow-lg"
                    data-aos="fade-right">Notre Blog</h1>
                <p class="mt-4 text-yellow-100 text-xl md:text-2xl lg:text-3xl font-light" data-aos="fade-left">
                    Découvrez nos articles, conseils et actualités inspirantes.
                </p>
            </div>
        </section>

        <div class="max-w-6xl mx-auto px-4 mt-10 py-10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="relative w-full md:w-1/3">
                <input type="text" id="searchInput" placeholder="Rechercher un article..."
                    class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div class="flex flex-wrap justify-center md:justify-end items-center gap-4 w-full md:w-2/3">
                <button class="filter-btn bg-red-600 text-white text-sm font-semibold px-4 py-2 rounded-full"
                    data-category="all">Tous</button>
                <button class="filter-btn bg-gray-200 text-black text-sm font-semibold px-4 py-2 rounded-full"
                    data-category="COMMUNICATION">Communication</button>
                <button class="filter-btn bg-gray-200 text-black text-sm font-semibold px-4 py-2 rounded-full"
                    data-category="DIGITAL">Digital</button>
                <button class="filter-btn bg-gray-200 text-black text-sm font-semibold px-4 py-2 rounded-full"
                    data-category="FORMATIONS">Formations</button>
            </div>
        </div>

        @if (isset($featured) && $featured)
            <section class="py-12 bg-gray-50">
                <div class="max-w-6xl mx-auto px-4">
                    <h2 class="text-xl font-semibold text-gray-900 mb-8">Article à la une</h2>
                    <div
                        class="bg-white rounded-2xl shadow-sm overflow-hidden flex flex-col md:flex-row border border-gray-100">
                        <div class="md:w-1/2">
                            <img src="{{ asset($featured->image) }}" alt="{{ $featured->title }}"
                                class="w-full h-64 md:h-full object-cover">
                        </div>
                        <div class="md:w-1/2 p-8 flex flex-col justify-between">
                            <div>
                                <span
                                    class="text-red-600 text-sm font-semibold uppercase tracking-wide">{{ $featured->category }}</span>
                                <h3 class="text-2xl font-bold text-gray-900 mt-2">{{ $featured->title }}</h3>
                                <p class="text-gray-600 mt-4 leading-relaxed">{{ Str::limit($featured->excerpt, 180) }}</p>
                            </div>
                            <div class="mt-6">
                                <a href="{{ route('blog.show', $featured->slug) }}"
                                    class="inline-flex items-center bg-red-700 hover:bg-red-800 text-white font-semibold py-3 px-6 rounded-md transition duration-300">
                                    Lire l'article <span class="ml-2">→</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <div class="container mx-auto px-4 py-12">
            <h2 class="text-xl font-semibold mb-8 text-gray-800">Derniers articles</h2>
            <div id="blog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                @forelse($articles as $article)
                    <div class="blog-card bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300"
                        data-category="{{ strtoupper($article->category) }}">
                        <div class="relative h-48">
                            <img src="{{ asset($article->image) }}" class="w-full h-full object-cover"
                                alt="{{ $article->title }}">
                            <span
                                class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                                {{ $article->category }}
                            </span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-3 text-gray-900 leading-tight">{{ $article->title }}</h3>
                            <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($article->excerpt, 100) }}</p>
                            <a href="{{ route('blog.show', $article->slug) }}"
                                class="flex items-center text-red-600 font-semibold hover:text-red-800 transition-colors">
                                Lire la suite <span class="ml-1">→</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12">
                        <p class="text-center text-gray-500 italic">Aucun article trouvé pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <section class="py-20 bg-[#0F172A] text-white text-center relative overflow-hidden">
            <div class="container mx-auto px-6 relative z-10">
                <h2 class="text-3xl sm:text-4xl font-bold mb-6 font-lora tracking-tight">Prêt à booster votre communication
                    ?</h2>
                <p class="text-base sm:text-lg mb-10 text-gray-300 font-lora max-w-2xl mx-auto">
                    Discutons ensemble de vos besoins et trouvons la solution adaptée.
                </p>
                <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                    <a href="{{ url('/contact') }}"
                        class="bg-[#CA161A] text-white font-bold py-3 px-8 rounded-md hover:bg-[#b51216] transition duration-300 w-full sm:w-auto text-lg transform hover:scale-105">
                        Faire une demande gratuite &rarr;
                    </a>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('js/script-blog.js') }}"></script>
@endpush
