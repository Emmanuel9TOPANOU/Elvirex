<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Elvirex Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}?v={{ time() }}">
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
    <p class="text-gray-400 text-lg font-light tracking-widest uppercase">Espace Administration</p>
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
                    <h2 class="text-3xl font-bold text-gray-900">Bon retour !</h2>
                    <p class="text-gray-500 mt-2">Connectez-vous pour gérer votre plateforme.</p>
                </div>

                @if (session('status'))
                    <div class="mb-6 font-medium text-sm text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div class="space-y-2">
                        <label for="email" class="text-xs font-bold uppercase tracking-widest text-gray-700">Adresse Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                <i class="ph ph-envelope-simple text-xl"></i>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                                class="block w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition-all duration-200 shadow-sm text-gray-900" 
                                placeholder="votre email" />
                        </div>
                        @error('email')
                            <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
    <div class="flex justify-between items-center">
        <label for="password" class="text-xs font-bold uppercase tracking-widest text-gray-700">Mot de passe</label>
    </div>
    <div class="relative">
        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
            <i class="ph ph-lock-simple text-xl"></i>
        </span>
        <input id="password" type="password" name="password" required autocomplete="current-password"
            class="block w-full pl-12 pr-12 py-4 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition-all duration-200 shadow-sm text-gray-900" 
            placeholder="Votre mot de passe" />
        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600 transition-colors duration-200">
            <i id="eyeIcon" class="ph ph-eye text-xl"></i>
        </button>
    </div>
    @error('password')
        <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
    @enderror
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function() {
            // Basculer le type de l'input
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Changer l'icône de l'œil
            if (type === 'password') {
                eyeIcon.className = 'ph ph-eye text-xl';
            } else {
                eyeIcon.className = 'ph ph-eye-slash text-xl';
            }
        });
    });
</script>

              

                    
                    <div class="pt-4">
                        <button type="submit" 
                            class="w-full flex items-center justify-center gap-3 py-4 bg-black text-white rounded-2xl font-bold text-lg hover:bg-gray-900 transform active:scale-[0.98] transition-all duration-200 shadow-xl shadow-gray-200">
                            Se connecter
                            <i class="ph ph-arrow-right font-bold"></i>
                        </button>
                    </div>
                </form>

                @if ($canRegisterAdmin)
                    <p class="mt-8 text-center text-sm text-gray-500">
                        Aucun administrateur n’a encore été créé.
                        <a href="{{ route('register') }}" class="font-bold text-red-600 hover:text-red-700">
                            Créer le premier compte administrateur
                        </a>
                    </p>
                @endif

            </div>
        </div>
    </div>
</body>
</html>