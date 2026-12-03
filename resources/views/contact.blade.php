@extends('layouts.app')

@section('title', 'contacts - Elvirex Communication')

@section('content')

    <style>
        .contact-select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='%236b7280' stroke-width='1.8'%3E%3Cpath d='M6 8l4 4 4-4' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-position: right 0.875rem center;
            background-repeat: no-repeat;
            background-size: 1.25rem;
            padding-right: 3rem;
        }

        .contact-select:hover {
            border-color: #ef4444;
        }

        .contact-select:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12);
        }
    </style>

    <main class="mt-24">

        <!-- Section Contact -->
        <section class="bg-[#F8F9FC] py-16 md:py-24 lg:py-32">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-[#111827] font-sans tracking-tight mb-4">
                    Contact
                </h1>

                <!-- Fil d'Ariane (Breadcrumb) -->
                <nav class="flex items-center space-x-2 text-sm md:text-base">
                    <a href="{{ url('/') }}" class="text-gray-500 hover:text-gray-700 transition-colors">Accueil</a>
                    <span class="text-gray-400">
                        <!-- Icône flèche droite -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                    <span class="text-[#ef4444]">Contact</span>
                </nav>
            </div>
        </section>


        <!-- Section Contact & Devis -->
        <section class="bg-white py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">

                <!-- Grille principale -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:items-stretch">

                    <!-- COLONNE GAUCHE : FORMULAIRES -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 h-full flex flex-col">

                            <!-- En-tête avec Onglets -->
                            <div class="p-8 pb-0">
                                <div class="flex items-center gap-6 mb-6 border-b border-gray-100 pb-4">
                                    <button id="btn-demande-devis"
                                        class="text-red-600 font-semibold text-lg border-b-2 border-red-600 pb-2 transition-colors">
                                        Demander un devis
                                    </button>
                                    <button id="btn-contact-general"
                                        class="text-gray-500 hover:text-gray-800 font-medium text-lg pb-2 transition-colors">
                                        Contact général
                                    </button>
                                </div>
                                <p id="form-description" class="text-gray-600 text-sm mb-8">
                                    Décrivez votre projet en détail pour recevoir un devis adapté à vos besoins.
                                </p>
                            </div>

                            <!-- Contenu des formulaires -->
                            <div class="p-8 pt-0 flex-grow">

                                <!-- FORMULAIRE DE DEVIS (Visible par défaut) -->
                                <div id="devis-form">
                                    <form id="devis-formulaire" class="space-y-6">

                                        <!-- Ligne 1 : Nom & Entreprise -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label for="full-name"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Nom complet <span
                                                        class="text-red-500">*</span></label>
                                                <input type="text" id="full-name" name="full-name"
                                                    placeholder="Votre nom complet..."
                                                    class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition">
                                            </div>
                                            <div>
                                                <label for="company"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Nom de
                                                    l'entreprise</label>
                                                <input type="text" id="devis-company" name="company"
                                                    placeholder="Votre entreprise..."
                                                    class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition">
                                            </div>
                                        </div>

                                        <!-- Ligne 2 : Email & Téléphone -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label for="devis-email"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Email professionnel
                                                    <span class="text-red-500">*</span></label>
                                                <input type="email" id="devis-email" name="email"
                                                    placeholder="Votre email professionnel..."
                                                    class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition">
                                            </div>
                                            <div>
                                                <label for="devis-phone"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                                <input type="tel" id="devis-phone" name="phone"
                                                    placeholder="Votre numéro..."
                                                    class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition">
                                            </div>
                                        </div>

                                        <!-- Ligne 3 : Service concerné (Pleine largeur) -->
                                        <div>
                                            <label for="devis-service"
                                                class="block text-sm font-medium text-gray-700 mb-1">Service concerné <span
                                                    class="text-red-500">*</span></label>
                                            <select id="devis-service" name="service"
                                                class="contact-select block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none transition bg-white">
                                                <option value="">Sélectionnez...</option>
                                                <option>Branding & Identité visuelle</option>
                                                <option>Création de site web</option>
                                                <option>Marketing digital</option>
                                                <option>Community Management</option>
                                                <option>Publicité digitale</option>
                                                <option>Formation</option>
                                                <option>Événementiel</option>
                                                <option>Recrutement</option>
                                                <option>Autre</option>
                                            </select>
                                        </div>

                                        <!-- Ligne 4 : Budget & Délai -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label for="devis-budget"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Budget estimatif
                                                    <span class="text-red-500">*</span></label>
                                                <select id="devis-budget" name="budget"
                                                    class="contact-select block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none transition bg-white">
                                                    <option value="">Sélectionnez votre budget</option>
                                                    <option>Moins de 100 000 FCFA</option>
                                                    <option>Entre 100 000 et 300 000 FCFA</option>
                                                    <option>Entre 300 000 et 500 000 FCFA</option>
                                                    <option>Entre 500 000 et 1 000 000 FCFA</option>
                                                    <option>Plus de 1 000 000 FCFA</option>
                                                    <option>Je ne sais pas encore</option>
                                                    <option>À discuter</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="devis-deadline"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Délai souhaité
                                                    <span class="text-red-500">*</span></label>
                                                <select id="devis-deadline" name="deadline"
                                                    class="contact-select block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none transition bg-white">
                                                    <option value="">Sélectionnez votre délai</option>
                                                    <option>Le plus rapidement possible</option>
                                                    <option>Sous 1 semaine</option>
                                                    <option>Sous 2 semaines</option>
                                                    <option>Sous 1 mois</option>
                                                    <option>Sous 2 à 3 mois</option>
                                                    <option>Plus de 3 mois</option>
                                                    <option>Date flexible</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Message -->
                                        <div>
                                            <label for="devis-description"
                                                class="block text-sm font-medium text-gray-700 mb-1">Message <span
                                                    class="text-red-500">*</span></label>
                                            <textarea id="devis-description" name="project-description" rows="4"
                                                placeholder="Décrivez votre projet, vos objectifs, vos contraintes..."
                                                class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition resize-none"></textarea>
                                        </div>

                                        <!-- Bouton Envoyer -->
                                        <button type="submit"
                                            class="w-full bg-[#b91c1c] text-white font-semibold py-3 rounded-lg shadow hover:bg-red-800 transition-all duration-300">
                                            Demander un devis
                                        </button>
                                    </form>
                                </div>

                                <!-- FORMULAIRE DE CONTACT (Caché par défaut) -->
                                <div id="contact-content" class="hidden">
                                    <form id="contact-form" class="space-y-6">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label for="contact-nom"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Nom <span
                                                        class="text-red-500">*</span></label>
                                                <input type="text" id="contact-nom" name="nom"
                                                    placeholder="Votre nom..."
                                                    class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition">
                                            </div>
                                            <div>
                                                <label for="contact-prenom"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Prénom <span
                                                        class="text-red-500">*</span></label>
                                                <input type="text" id="contact-prenom" name="prenom"
                                                    placeholder="Votre prénom..."
                                                    class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition">
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label for="contact-email"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Email <span
                                                        class="text-red-500">*</span></label>
                                                <input type="email" id="contact-email" name="email"
                                                    placeholder="Votre email..."
                                                    class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition">
                                            </div>
                                            <div>
                                                <label for="contact-telephone"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                                <input type="tel" id="contact-telephone" name="telephone"
                                                    placeholder="Votre numéro..."
                                                    class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition">
                                            </div>
                                        </div>

                                        <div>
                                            <label for="contact-service"
                                                class="block text-sm font-medium text-gray-700 mb-1">Service souhaité <span
                                                    class="text-red-500">*</span></label>
                                            <select id="contact-service" name="service"
                                                class="contact-select block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none transition bg-white">
                                                <option value="">Sélectionnez un service...</option>
                                                <option>Branding & Identité visuelle</option>
                                                <option>Création de site web</option>
                                                <option>Marketing digital</option>
                                                <option>Community Management</option>
                                                <option>Publicité digitale</option>
                                                <option>Formation</option>
                                                <option>Événementiel</option>
                                                <option>Recrutement</option>
                                                <option>Autre</option>
                                            </select>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label for="contact-budget"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Budget estimatif <span
                                                        class="text-red-500">*</span></label>
                                                <select id="contact-budget" name="budget"
                                                    class="contact-select block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none transition bg-white">
                                                    <option value="">Sélectionnez votre budget</option>
                                                    <option>Moins de 100 000 FCFA</option>
                                                    <option>Entre 100 000 et 300 000 FCFA</option>
                                                    <option>Entre 300 000 et 500 000 FCFA</option>
                                                    <option>Entre 500 000 et 1 000 000 FCFA</option>
                                                    <option>Plus de 1 000 000 FCFA</option>
                                                    <option>Je ne sais pas encore</option>
                                                    <option>À discuter</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="contact-delai"
                                                    class="block text-sm font-medium text-gray-700 mb-1">Délai souhaité <span
                                                        class="text-red-500">*</span></label>
                                                <select id="contact-delai" name="delai"
                                                    class="contact-select block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none transition bg-white">
                                                    <option value="">Sélectionnez votre délai</option>
                                                    <option>Le plus rapidement possible</option>
                                                    <option>Sous 1 semaine</option>
                                                    <option>Sous 2 semaines</option>
                                                    <option>Sous 1 mois</option>
                                                    <option>Sous 2 à 3 mois</option>
                                                    <option>Plus de 3 mois</option>
                                                    <option>Date flexible</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div>
                                            <label for="contact-message"
                                                class="block text-sm font-medium text-gray-700 mb-1">Message <span
                                                    class="text-red-500">*</span></label>
                                            <textarea id="contact-message" name="message" rows="4" placeholder="Votre message..."
                                                class="block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 transition resize-none"></textarea>
                                        </div>
                                        <button type="submit"
                                            class="w-full bg-[#b91c1c] text-white font-semibold py-3 rounded-lg shadow hover:bg-red-800 transition-all duration-300">
                                            Envoyer le message
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- COLONNE DROITE : COORDONNÉES + CARTE -->
                    <div class="contact-details space-y-6">
                        <!-- Bloc Coordonnées -->
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                            <h3 class="font-bold text-black text-2xl mb-8">Nos coordonnées</h3>
                            <ul class="space-y-6 text-sm text-gray-600">
                                <!-- Adresse -->
                                <li class="flex items-start gap-4">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center bg-red-50 text-red-500">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 mb-1">Adresse</p>
                                        <p class="leading-relaxed">Von fin cloture ITAA, cinquième von à gauche puis
                                            première à droite.</p>
                                    </div>
                                </li>
                                <!-- Téléphone -->
                                <li class="flex items-start gap-4">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center bg-red-50 text-red-500">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-11A16 16 0 013 5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 mb-1">Téléphone</p>
                                        <p>+229 01 43 72 18 65</p>
                                        <p>+229 01 54 65 66 73</p>
                                        <p>+229 01 96 45 43 93</p>
                                    </div>
                                </li>
                                <!-- Email -->
                                <li class="flex items-start gap-4">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center bg-red-50 text-red-500">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 mb-1">Email</p>
                                        <p>elvirex@gmail.com</p>
                                    </div>
                                </li>
                                <!-- Horaires -->
                                <li class="flex items-start gap-4">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center bg-red-50 text-red-500">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 mb-1">Horaires</p>
                                        <p>Lun - Jeu : 8h30 - 18h30</p>
                                        <p>Ven : 8h30 - 12h30</p>
                                        <p>Sam - Dim : Fermé</p>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <!-- Bloc Carte -->
                        <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-200 h-[300px]">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d337.79419470507395!2d2.3262655209869214!3d6.423845118808318!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sfr!2sbj!4v1763028704592!5m2!1sfr!2sbj"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <script>
            // Numéro WhatsApp (sans le + ni les espaces)
            const WHATSAPP_NUMBER = "229196454393";

            // Gestion des onglets
            const btnContact = document.getElementById('btn-contact-general');
            const btnDevis = document.getElementById('btn-demande-devis');
            const contactContent = document.getElementById('contact-content');
            const devisForm = document.getElementById('devis-form');
            const formDescription = document.getElementById('form-description');

            function showContact() {
                contactContent.classList.remove('hidden');
                devisForm.classList.add('hidden');
                formDescription.textContent =
                    "Remplissez le formulaire ci-dessous et notre équipe vous répondra dans les 24 heures.";

                // Styles bouton Contact actif
                btnContact.classList.add('text-red-600', 'border-b-2', 'border-red-600', 'font-semibold');
                btnContact.classList.remove('text-gray-500', 'font-medium');

                // Styles bouton Devis inactif
                btnDevis.classList.remove('text-red-600', 'border-b-2', 'border-red-600', 'font-semibold');
                btnDevis.classList.add('text-gray-500', 'font-medium');
            }

            function showDevis() {
                contactContent.classList.add('hidden');
                devisForm.classList.remove('hidden');
                formDescription.textContent = "Décrivez votre projet en détail pour recevoir un devis adapté à vos besoins.";

                // Styles bouton Devis actif
                btnDevis.classList.add('text-red-600', 'border-b-2', 'border-red-600', 'font-semibold');
                btnDevis.classList.remove('text-gray-500', 'font-medium');

                // Styles bouton Contact inactif
                btnContact.classList.remove('text-red-600', 'border-b-2', 'border-red-600', 'font-semibold');
                btnContact.classList.add('text-gray-500', 'font-medium');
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
                const prenom = document.getElementById('contact-prenom').value.trim();
                const email = document.getElementById('contact-email').value.trim();
                const telephone = document.getElementById('contact-telephone').value.trim();
                const service = document.getElementById('contact-service').value;
                const budget = document.getElementById('contact-budget').value;
                const delai = document.getElementById('contact-delai').value;
                const message = document.getElementById('contact-message').value.trim();

                if (!nom || !prenom || !email || !service || !budget || !delai || !message) {
                    alert("Veuillez remplir tous les champs obligatoires");
                    return;
                }

                const whatsappMessage = `*📩 NOUVEAU MESSAGE - CONTACT GÉNÉRAL*\n\n` +
                    `👤 *Nom:* ${nom}\n` +
                    `👤 *Prénom:* ${prenom}\n` +
                    `📧 *Email:* ${email}\n` +
                    `📞 *Téléphone:* ${telephone || "Non renseigné"}\n` +
                    `🛠️ *Service souhaité:* ${service}\n` +
                    `💰 *Budget estimatif:* ${budget}\n` +
                    `⏱️ *Délai souhaité:* ${delai}\n` +
                    `💬 *Message:*\n${message}`;

                sendToWhatsApp(whatsappMessage);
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

                if (!nom || !email || !telephone || !service || !budget || !deadline || !description) {
                    alert("Veuillez remplir tous les champs obligatoires");
                    return;
                }

                const whatsappMessage = `*📋 DEMANDE DE DEVIS*\n\n` +
                    `Nom complet: ${nom}\n` +
                    `Email: ${email}\n` +
                    `Téléphone: ${telephone}\n` +
                    `Entreprise: ${entreprise || "Non renseigné"}\n` +
                    `Service souhaité: ${service}\n` +
                    `Budget estimé: ${budget || "Non renseigné"}\n` +
                    `Délai souhaité: ${deadline || "Non renseigné"}\n` +
                    `Description du projet: ${description}`;

                sendToWhatsApp(whatsappMessage);
                devisFormulaire.reset();
            });
        </script>









    </main>



@endsection
