@extends('layouts.app')

@section('title', 'contacts - Elvirex Communication')

@section('content')



    <main class="mt-24">


        <!-- Section Contactez-nous -->
        <section
            class="relative h-[70vh] sm:h-[75vh] md:h-[80vh] lg:h-[85vh] bg-cover bg-center text-white flex items-center justify-center p-4 "
            style="background-image: url('{{ asset('assets/images/Elvi_45.jpeg') }}');" data-aos-duration="400">
            <!-- Overlay sombre -->
            <div class="absolute inset-0 bg-black/60"></div>

            <!-- Contenu (titre centré) -->
            <div class="relative z-10 text-center">
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold font-lora tracking-wide drop-shadow-lg "
                    data-aos="fade-right">
                    Contactez-Nous
                </h1>
                <p class="mt-4 text-lg md:text-xl lg:text-2xl text-yellow-100 font-light" data-aos="fade-left">
                    Parlez nous de votre projets, nous vous répondrons dans les plus brefs délais.
                </p>
            </div>
        </section>


        <!-- bouton principal -->
        <div class="buttons-container flex gap-4 justify-center mt-6">
            <button id="btn-contact-general"
                class="btn-switch bg-red-600 text-white font-semibold px-6 py-3 rounded-full shadow-md transition-all duration-500">
                Contact Général
            </button>

            <button id="btn-demande-devis"
                class="btn-switch bg-gray-200 text-black font-semibold px-6 py-3 rounded-full shadow-md transition-all duration-500">
                Demande de devis
            </button>
        </div>


        <div class="main-container relative max-w-6xl mx-auto py-10 px-4">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:items-stretch">

                <!-- FORMULAIRE -->
                <div class="lg:col-span-2">
                    <!-- Contact -->
                    <div id="contact-content" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                        <div class="p-10 flex flex-col justify-between h-full">

                            <!-- Header -->
                            <div class="mb-8">
                                <h3 class="text-2xl font-bold text-black mb-2">Envoyez-nous un message</h3>
                                <p class="text-gray-600 text-sm">
                                    Remplissez le formulaire ci-dessous et notre équipe vous répondra dans les 24
                                    heures.
                                </p>
                            </div>

                            <!-- Formulaire -->
                            <form id="contact-form" class="space-y-6">

                                <!-- Nom & Email -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-black">Nom complet</label>
                                        <input type="text" id="contact-nom" placeholder="Votre nom complet"
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-black">E-mail</label>
                                        <input type="email" id="contact-email" placeholder="Votre email"
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                    </div>
                                </div>

                                <!-- Téléphone & Entreprise -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-black">Téléphone</label>
                                        <input type="text" id="contact-telephone" placeholder="+229 ......."
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-black">Entreprise</label>
                                        <input type="text" id="contact-entreprise" placeholder="Votre entreprise"
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                    </div>
                                </div>

                                <!-- Message -->
                                <div>
                                    <label class="block text-sm font-medium text-black">Message</label>
                                    <textarea id="contact-message" rows="5" placeholder="Votre message..."
                                        class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"></textarea>
                                </div>

                                <!-- Consentement -->
                                <div class="flex items-start gap-2 pt-1">
                                    <input type="checkbox" id="consent"
                                        class="h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                    <label for="consent" class="text-sm text-black">
                                        J’accepte que mes données soient utilisées dans le cadre de ma demande et de la
                                        relation commerciale.
                                    </label>
                                </div>

                                <!-- Bouton Envoyer -->
                                <button type="submit"
                                    class="w-full bg-red-600 text-white font-semibold py-3 rounded-lg shadow-lg hover:bg-red-700 hover:scale-105 transform transition-all duration-300 flex justify-center items-center gap-2">
                                    <svg class="w-5 h-5 -rotate-45" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                    Envoyer
                                </button>
                            </form>
                        </div>
                    </div>


                    <!-- Devis -->
                    <div id="devis-form" class="hidden flex items-center justify-center min-h-screen bg-gray-50 p-4 sm:p-8">
                        <div class="w-full max-w-2xl bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">

                            <!-- Header -->
                            <header
                                class="p-8 border-b border-gray-200 bg-gradient-to-r from-red-600 to-yellow-500 text-white">
                                <h1 class="text-2xl font-bold">Demandez votre devis personnalisé</h1>
                                <p class="mt-2 text-sm">Décrivez votre projet en détail pour recevoir un devis adapté à
                                    vos besoins.</p>
                            </header>

                            <!-- Formulaire -->
                            <form id="devis-formulaire" class="p-8 space-y-6">

                                <!-- Informations personnelles -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="full-name" class="block text-sm font-medium text-black">Nom
                                            complet</label>
                                        <input type="text" id="full-name" name="full-name"
                                            placeholder="votre nom complet ...."
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                    </div>

                                    <div>
                                        <label for="email" class="block text-sm font-medium text-black">E-mail</label>
                                        <input type="email" id="devis-email" name="email" placeholder="votre email...."
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                    </div>

                                    <div>
                                        <label for="phone" class="block text-sm font-medium text-black">Téléphone</label>
                                        <input type="tel" id="devis-phone" name="phone" placeholder="+229 ..."
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                    </div>

                                    <div>
                                        <label for="company"
                                            class="block text-sm font-medium text-black">Entreprise</label>
                                        <input type="text" id="devis-company" name="company"
                                            placeholder="Votre entreprise"
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                    </div>
                                </div>

                                <!-- Détails du projet -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label for="service" class="block text-sm font-medium text-black">Service
                                            souhaité</label>
                                        <select id="devis-service" name="service"
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                            <option value="">Sélectionnez un service</option>
                                            <option>Développement web</option>
                                            <option>Design UX/UI</option>
                                            <option>Marketing digital</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="budget" class="block text-sm font-medium text-black">Budget
                                            estimé</label>
                                        <select id="devis-budget" name="budget"
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                            <option value="">Sélectionnez votre budget</option>
                                            <option>Moins de 100.000f</option>
                                            <option>100.000 - 150.000f</option>
                                            <option>Plus de 150.000f</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="deadline" class="block text-sm font-medium text-black">Délai
                                            souhaité</label>
                                        <select id="devis-deadline" name="deadline"
                                            class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                                            <option value="">Sélectionnez votre délai</option>
                                            <option>Moins de 1 mois</option>
                                            <option>1 à 3 mois</option>
                                            <option>Plus de 3 mois</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Description du projet -->
                                <div>
                                    <label for="project-description" class="block text-sm font-medium text-black">Décrivez
                                        votre projet</label>
                                    <textarea id="devis-description" name="project-description" rows="5"
                                        placeholder="Décrivez votre projet, vos objectifs, vos contraintes..."
                                        class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"></textarea>
                                </div>

                                <!-- Consentement -->
                                <div class="flex items-start gap-2 pt-1">
                                    <input type="checkbox" id="data-consent"
                                        class="h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                    <label for="data-consent" class="text-sm text-black">
                                        J'accepte que mes données soient utilisées dans le cadre de ma demande et de la
                                        relation commerciale.
                                    </label>
                                </div>

                                <!-- Bouton Envoyer -->
                                <button type="submit"
                                    class="w-full bg-red-600 text-white font-semibold py-3 rounded-lg shadow-lg hover:bg-red-700 hover:scale-105 transform transition-all duration-300 flex justify-center items-center gap-2">
                                    <svg class="w-5 h-5 -rotate-45" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                    Envoyer
                                </button>
                            </form>
                        </div>
                    </div>

                </div>


                <!-- COORDONNÉES + CARTE -->
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="font-semibold text-black text-xl mb-6">Nos coordonnées</h3>
                        <ul class="space-y-5 text-sm text-black">
                            <li class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg flex items-center justify-center text-white p-1 bg-gradient-to-br from-red-600 to-yellow-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-black">Adresse</p>
                                    <p>Von fin cloture ITAA en quittant carrefour<br>ITAA, cinquième von à gauche
                                        puis première à droite.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg flex items-center justify-center text-white p-1 bg-gradient-to-br from-red-600 to-yellow-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-11A16 16 0 013 5z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-black">Téléphone</p>
                                    <p>+229 0143721865<br>+229 0154656673</p>
                                    <p class="text-xs text-gray-500">+229 0196454393</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg flex items-center justify-center text-white bg-gradient-to-br from-red-600 to-yellow-500 shadow-md">
                                    <i class="ph ph-envelope text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-black">E-mail</p>
                                    <p>elviriexC@gmail.com</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg flex items-center justify-center text-white p-1 bg-gradient-to-br from-red-600 to-yellow-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-black">Horaires</p>
                                    <p>Lun - Jeu : 8h30 - 18h30</p>
                                    <p>Ven : 8h30 - 12h30</p>
                                    <p>Sam - Dim : Fermé</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="rounded-xl overflow-hidden shadow-md">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d337.79419470507395!2d2.3262655209869214!3d6.423845118808318!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sfr!2sbj!4v1763028704592!5m2!1sfr!2sbj"
                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Numéro WhatsApp (sans le + ni les espaces)
            const WHATSAPP_NUMBER = "22943721865";

            // Gestion des onglets
            const btnContact = document.getElementById('btn-contact-general');
            const btnDevis = document.getElementById('btn-demande-devis');
            const contactContent = document.getElementById('contact-content');
            const devisForm = document.getElementById('devis-form');

            function showContact() {
                contactContent.classList.remove('hidden');
                devisForm.classList.add('hidden');
                btnContact.classList.remove('bg-gray-200', 'text-black');
                btnContact.classList.add('bg-red-600', 'text-white');
                btnDevis.classList.remove('bg-red-600', 'text-white');
                btnDevis.classList.add('bg-gray-200', 'text-black');
            }

            function showDevis() {
                contactContent.classList.add('hidden');
                devisForm.classList.remove('hidden');
                btnDevis.classList.remove('bg-gray-200', 'text-black');
                btnDevis.classList.add('bg-red-600', 'text-white');
                btnContact.classList.remove('bg-red-600', 'text-white');
                btnContact.classList.add('bg-gray-200', 'text-black');
            }

            btnContact.addEventListener('click', showContact);
            btnDevis.addEventListener('click', showDevis);

            // Fonction pour envoyer un message WhatsApp
            function sendToWhatsApp(message) {
                const encodedMessage = encodeURIComponent(message);
                const whatsappUrl = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodedMessage}`;
                window.open(whatsappUrl, '_blank');
            }

            // Formulaire de contact
            const contactForm = document.getElementById('contact-form');
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const nom = document.getElementById('contact-nom').value.trim();
                const email = document.getElementById('contact-email').value.trim();
                const telephone = document.getElementById('contact-telephone').value.trim();
                const entreprise = document.getElementById('contact-entreprise').value.trim();
                const message = document.getElementById('contact-message').value.trim();
                const consent = document.getElementById('consent').checked;

                if (!nom || !email || !telephone || !message) {
                    alert("Veuillez remplir tous les champs obligatoires (Nom, Email, Téléphone, Message)");
                    return;
                }

                if (!consent) {
                    alert("Veuillez accepter les conditions d'utilisation des données");
                    return;
                }

                const whatsappMessage = `*📩 NOUVEAU MESSAGE - CONTACT GÉNÉRAL*\n\n` +
                    `👤 *Nom complet:* ${nom}\n` +
                    `📧 *Email:* ${email}\n` +
                    `📞 *Téléphone:* ${telephone}\n` +
                    `🏢 *Entreprise:* ${entreprise || "Non renseigné"}\n` +
                    `💬 *Message:*\n${message}\n\n` +
                    `✅ Consentement: Accepté`;

                sendToWhatsApp(whatsappMessage);

                // Réinitialiser le formulaire
                contactForm.reset();
            });

            // Formulaire de devis
            const devisFormulaire = document.getElementById('devis-formulaire');
            devisFormulaire.addEventListener('submit', function(e) {
                e.preventDefault();

                const nom = document.getElementById('full-name').value.trim();
                const email = document.getElementById('devis-email').value.trim();
                const telephone = document.getElementById('devis-phone').value.trim();
                const entreprise = document.getElementById('devis-company').value.trim();
                const service = document.getElementById('devis-service').value;
                const budget = document.getElementById('devis-budget').value;
                const deadline = document.getElementById('devis-deadline').value;
                const description = document.getElementById('devis-description').value.trim();
                const consent = document.getElementById('data-consent').checked;

                if (!nom || !email || !telephone || !service || !budget || !deadline || !description) {
                    alert("Veuillez remplir tous les champs obligatoires");
                    return;
                }

                if (!consent) {
                    alert("Veuillez accepter les conditions d'utilisation des données");
                    return;
                }

                const whatsappMessage = `*📋 DEMANDE DE DEVIS*\n\n` +
                    `Nom complet: ${nom}\n` +
                    `Email: ${email}\n` +
                    `Téléphone: ${telephone}\n` +
                    `Entreprise: ${entreprise || "Non renseigné"}\n` +
                    `Service souhaité: ${service}\n` +
                    `Budget estimé: ${budget}\n` +
                    `Délai souhaité: ${deadline}\n` +
                    `Description du projet: ${description}\n\n` +
                    `Consentement: Accepté`;

                sendToWhatsApp(whatsappMessage);

                // Réinitialiser le formulaire
                devisFormulaire.reset();
            });
        </script>






        <section class="py-12 bg-gray-50">
        </section>



        <!-- Section FAQ -->
        <section class="bg-black py-16">
            <div class="container mx-auto px-4 max-w-7xl">

                <div class="text-center mb-12" data-aos-delay="200" data-aos="fade-up" data-aos-duration="500">
                    <h2 class="text-3xl font-bold text-white uppercase tracking-wider">Questions <span
                            class="text-yellow-500">Fréquentes</span></h2>
                </div>

                <div class="space-y-6">

                    <div data-aos-delay="200" data-aos="fade-up" data-aos-duration="500"
                        class="border border-white rounded-lg py-6 px-6 transition-transform duration-300 hover:scale-105 hover:shadow-lg">
                        <div class="flex flex-col">
                            <button class="text-center focus:outline-none w-full">
                                <p class="text-lg font-semibold text-yellow-500 mb-2">Quels sont vos délais de
                                    réponses
                                    ?</p>
                            </button>
                            <div class="text-white ml-20 text-base text-left">
                                <p>Nous nous engageons à répondre à toute demande dans un délai de 24 heures.</p>
                            </div>
                        </div>
                    </div>

                    <div data-aos-delay="400" data-aos="fade-up" data-aos-duration="500"
                        class="border border-white rounded-lg py-6 px-6 transition-transform duration-300 hover:scale-105 hover:shadow-lg">
                        <div class="flex flex-col">
                            <button class="text-center focus:outline-none w-full">
                                <p class="text-lg font-semibold text-yellow-500 mb-2">Proposez-vous des devis
                                    gratuit ?
                                </p>
                            </button>
                            <div class="text-white text-base ml-20 text-left">
                                <p>Oui, tous nos devis sont gratuits et sans engagement. Nous prenons le temps
                                    d'analyser votre projet pour vous proposer une solution adaptée.</p>
                            </div>
                        </div>
                    </div>

                    <div data-aos-delay="800" data-aos="fade-up" data-aos-duration="500"
                        class="border border-white rounded-lg py-6 px-6 transition-transform duration-300 hover:scale-105 hover:shadow-lg">
                        <div class="flex flex-col">
                            <button class="text-center focus:outline-none w-full">
                                <p class="text-lg font-semibold text-yellow-500 mb-2">Travaillez-vous avec des
                                    entreprises de toutes tailles ?</p>
                            </button>
                            <div class="text-white ml-20 text-base text-left">
                                <p>Absolument !!! Nous accompagnons aussi bien les startups que les PME et grandes
                                    entreprises dans leurs projets de communication.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>






    </main>



@endsection

@push('scripts')
    <script src="{{ asset('js/srcipt-contact.js') }}"></script>
@endpush
