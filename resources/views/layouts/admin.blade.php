<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Elvirex</title>
    
    <!-- Favicon / Logo avec cache-busting -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}?v={{ time() }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Manrope', sans-serif !important; }
        .sidebar-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        #mobile-menu-check:checked ~ aside { transform: translateX(0); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <input type="checkbox" id="mobile-menu-check" class="hidden">
  

<aside class="fixed inset-y-0 left-0 z-50 w-72 bg-[#0F172A] text-slate-300 sidebar-transition -translate-x-full lg:translate-x-0 shadow-2xl lg:shadow-none">
    <div class="flex flex-col h-full">
        
        <div class="h-24 flex items-center justify-between px-6 border-b border-slate-800/50">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Elvirex" class="h-10 w-auto object-contain">
                <span class="text-xl font-bold tracking-tight text-white">
                    <span class="text-red-500 border-b-2 border-red-500">Elvi</span>rex
                </span>
            </div>
            
            <label for="mobile-menu-check" class="lg:hidden p-2 rounded-lg hover:bg-slate-800 cursor-pointer text-slate-400">
                <i class="ph ph-x text-2xl"></i>
            </label>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">Menu Principal</p>
            
            <a href="{{ route('admin.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.index') ? 'bg-red-600 text-white shadow-lg shadow-red-900/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="ph ph-chart-pie-slice text-xl"></i>
                <span class="font-medium">Dashboard</span>
            </a>

            <a href="{{ route('admin.blog.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.blog.*') ? 'bg-red-600 text-white shadow-lg shadow-red-900/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="ph ph-article text-xl"></i>
                <span class="font-medium">Blog</span>
            </a>

            <a href="{{ route('admin.projects.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.projects.*') ? 'bg-red-600 text-white shadow-lg shadow-red-900/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="ph ph-briefcase text-xl"></i>
                <span class="font-medium">Portfolio</span>
            </a>

            <a href="{{ route('admin.partners.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.partners.*') ? 'bg-red-600 text-white shadow-lg shadow-red-900/20' : 'hover:bg-slate-800 hover:text-white' }}">
                <i class="ph ph-megaphone text-xl"></i>
                <span class="font-medium">Elvirex Tv</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800/50 space-y-2">
            <a href="/" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg hover:bg-slate-800 transition">
                <i class="ph ph-arrow-square-out text-lg"></i>
                Voir le site
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-red-400 hover:bg-red-500/10 rounded-lg w-full transition text-left">
                    <i class="ph ph-sign-out text-lg"></i>
                    Déconnexion
                </button>
            </form>
        </div>
    </div>
</aside>

    <main class="flex-1 lg:ml-72 min-h-screen flex flex-col">
        
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 px-4 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <label for="mobile-menu-check" class="lg:hidden p-2 rounded-lg bg-slate-100 cursor-pointer">
                    <i class="ph ph-list text-2xl"></i>
                </label>
                <h2 class="text-xl font-bold text-slate-800 hidden sm:block">Vue d'ensemble</h2>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-900 leading-none">Administrateur</p>
                    <p class="text-xs text-slate-500 mt-1">elvirex@admin.com</p>
                </div>
                <div class="w-11 h-11 bg-gradient-to-tr from-red-500 to-rose-400 rounded-full border-2 border-white shadow-sm flex items-center justify-center text-white">
                    <i class="ph ph-user text-xl"></i>
                </div>
            </div>
        </header>

        <div class="p-4 lg:p-8 flex-1">
            <div class="max-w-7xl mx-auto">
                <div class="animate-in fade-in duration-500">
                    @yield('admin_content')
                </div>
            </div>
        </div>

        <footer class="p-8 text-center text-sm text-slate-400 border-t border-slate-200">
            &copy; 2026 Elvirex. Tous droits réservés.
        </footer>
    </main>

    <label for="mobile-menu-check" class="fixed inset-0 bg-slate-900/50 z-40 hidden backdrop-blur-sm lg:hidden peer-checked:block"></label>

</body>
</html>