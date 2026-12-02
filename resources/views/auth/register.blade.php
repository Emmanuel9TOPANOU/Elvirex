<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Elvirex Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="antialiased">
    <div class="flex min-h-screen bg-white">
        <div class="hidden lg:flex lg:w-1/2 bg-black relative items-center justify-center p-12 overflow-hidden">
            <div class="absolute top-[-10%] left-[-10%] w-64 h-64 bg-red-600 rounded-full blur-[120px] opacity-20"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-red-800 rounded-full blur-[150px] opacity-30"></div>

            <div class="relative z-10 w-full flex flex-col items-center justify-center text-center">
                <h1 class="text-5xl xl:text-6xl font-black text-white tracking-tighter mb-4 leading-none">
                    ELVIREX <span class="text-red-600">Communication</span>
                </h1>
                <p class="text-gray-400 text-lg font-light tracking-widest uppercase">Création de l’espace administration</p>
                <div class="mt-8 w-20 h-1 bg-red-600 rounded-full"></div>
            </div>

            <div class="absolute bottom-10 left-10 text-gray-500 text-xs font-mono uppercase tracking-[0.2em]">
                © {{ date('Y') }} Design by Elvirex
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-16 bg-gray-50">
            <div class="w-full max-w-md">
                <div class="lg:hidden text-center mb-10">
                    <h1 class="text-4xl font-black text-black tracking-tighter">
                        ELVIREX<span class="text-red-600">.</span>
                    </h1>
                </div>

                <div class="mb-10 text-center lg:text-left">
                    <h2 class="text-3xl font-bold text-gray-900">Créer le premier compte</h2>
                    <p class="text-gray-500 mt-2">Ce compte disposera des droits administrateur.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div class="space-y-2">
                        <label for="name" class="text-xs font-bold uppercase tracking-widest text-gray-700">Nom complet</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                <i class="ph ph-user text-xl"></i>
                            </span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                                autocomplete="name"
                                class="block w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition-all duration-200 shadow-sm text-gray-900"
                                placeholder="Votre nom">
                        </div>
                        @error('name')
                            <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="text-xs font-bold uppercase tracking-widest text-gray-700">Adresse Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                <i class="ph ph-envelope-simple text-xl"></i>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autocomplete="username"
                                class="block w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition-all duration-200 shadow-sm text-gray-900"
                                placeholder="votre email">
                        </div>
                        @error('email')
                            <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="text-xs font-bold uppercase tracking-widest text-gray-700">Mot de passe</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                <i class="ph ph-lock-simple text-xl"></i>
                            </span>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                class="block w-full pl-12 pr-12 py-4 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition-all duration-200 shadow-sm text-gray-900"
                                placeholder="Choisissez un mot de passe">
                            <button type="button" data-password-toggle="password" aria-controls="password"
                                aria-label="Afficher le texte saisi" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 transition-colors">
                                <i class="ph ph-eye text-xl" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-xs font-bold uppercase tracking-widest text-gray-700">Confirmer le mot de passe</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                <i class="ph ph-lock-key text-xl"></i>
                            </span>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                autocomplete="new-password"
                                class="block w-full pl-12 pr-12 py-4 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition-all duration-200 shadow-sm text-gray-900"
                                placeholder="Répétez le mot de passe">
                            <button type="button" data-password-toggle="password_confirmation"
                                aria-controls="password_confirmation" aria-label="Afficher le texte saisi"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 transition-colors">
                                <i class="ph ph-eye text-xl" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="pt-3">
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-3 py-4 bg-black text-white rounded-2xl font-bold text-lg hover:bg-gray-900 transform active:scale-[0.98] transition-all duration-200 shadow-xl shadow-gray-200">
                            Créer le compte administrateur
                            <i class="ph ph-arrow-right font-bold"></i>
                        </button>
                    </div>
                </form>

                <p class="mt-8 text-center text-sm text-gray-500">
                    Vous avez déjà un compte ?
                    <a href="{{ route('login') }}" class="font-bold text-red-600 hover:text-red-700">Se connecter</a>
                </p>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);
                const isVisible = input.type === 'password';

                input.type = isVisible ? 'text' : 'password';
                button.setAttribute('aria-label', isVisible ? 'Masquer le texte saisi' : 'Afficher le texte saisi');
                button.setAttribute('aria-pressed', String(isVisible));
                button.querySelector('i').className = `ph ${isVisible ? 'ph-eye-slash' : 'ph-eye'} text-xl`;
            });
        });
    </script>
</body>
</html>
