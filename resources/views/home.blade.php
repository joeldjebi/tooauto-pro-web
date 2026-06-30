@extends('layouts.app')

@section('title', 'TOOAUTO PRO - Gestion automobile intelligente')

@section('content')

    <!-- Section Fonctionnalités -->
    <section id="fonctionnalites" class="py-20 bg-gradient-to-br from-gray-50 to-blue-50 relative z-10 section-after-header">
        <!-- Séparateur visuel -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Fonctionnalités</span>
                    <span class="block font-handwriting text-gradient">innovantes</span>
                    <!-- Ligne décorative principale -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 rounded-full"></div>
                    <!-- Ligne décorative sous "innovantes" -->
                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-3/4 h-1.5 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full"></div>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Découvrez comment TOOAUTO PRO révolutionne la gestion automobile avec des outils intelligents et une interface intuitive
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Gestion centralisée -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 p-8 rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-database text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Gestion centralisée</h3>
                    <p class="text-gray-600">Rassemblez toutes les informations essentielles de vos véhicules sur une seule plateforme mobile.</p>
                </div>

                <!-- Suivi entretien -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-100 p-8 rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-tools text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Suivi entretien</h3>
                    <p class="text-gray-600">Suivez l'historique d'entretien, planifiez les interventions et gérez vos contrats.</p>
                </div>

                <!-- Connexion professionnels -->
                <div class="bg-gradient-to-br from-purple-50 to-violet-100 p-8 rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-purple-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-handshake text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Connexion professionnels</h3>
                    <p class="text-gray-600">Connectez-vous avec des garages, ateliers et prestataires certifiés du secteur.</p>
                </div>

                <!-- Interface intuitive -->
                <div class="bg-gradient-to-br from-orange-50 to-amber-100 p-8 rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-orange-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Interface intuitive</h3>
                    <p class="text-gray-600">Une interface moderne et personnalisée accessible depuis n'importe quel smartphone.</p>
                </div>

                <!-- Offres exclusives -->
                <div class="bg-gradient-to-br from-red-50 to-pink-100 p-8 rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-star text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Offres exclusives</h3>
                    <p class="text-gray-600">Accédez à des offres spécifiques et exclusives de nos partenaires certifiés.</p>
                </div>

                <!-- Sécurité garantie -->
                <div class="bg-gradient-to-br from-gray-50 to-slate-100 p-8 rounded-2xl card-hover">
                    <div class="w-16 h-16 bg-gray-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Sécurité garantie</h3>
                    <p class="text-gray-600">Hébergement sécurisé dans un Datacenter hautement disponible avec sauvegarde automatique.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Nos Offres -->
    <section id="offres" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Nos offres d'emploi</span>
                    <!-- Ligne décorative -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-green-400 to-blue-500 rounded-full"></div>
                </h2>
                <p class="text-xl text-gray-600">Rejoignez l'équipe TOOAUTO PRO et participez à la révolution numérique du secteur automobile</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Département Technique -->
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition-all duration-300 border-l-4 border-blue-500">
                    <div class="w-16 h-16 bg-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-code text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Département Technique</h3>
                    <p class="text-gray-600 mb-6">Développement, infrastructure et innovation technologique</p>
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-blue-500 mr-3 text-xs"></i>
                            <span>5 postes ouverts</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-blue-500 mr-3 text-xs"></i>
                            <span>Développeurs Full-Stack</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-blue-500 mr-3 text-xs"></i>
                            <span>DevOps Engineers</span>
                        </div>
                    </div>
                    <a href="{{ route('offres') }}#offres-tech" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- Département Commercial -->
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition-all duration-300 border-l-4 border-green-500">
                    <div class="w-16 h-16 bg-green-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Département Commercial</h3>
                    <p class="text-gray-600 mb-6">Vente, partenariats et développement commercial</p>
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-green-500 mr-3 text-xs"></i>
                            <span>3 postes ouverts</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-green-500 mr-3 text-xs"></i>
                            <span>Commercial Senior</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-green-500 mr-3 text-xs"></i>
                            <span>Chargé de partenariats</span>
                        </div>
                    </div>
                    <a href="{{ route('offres') }}#offres-commercial" class="inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- Département Marketing -->
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition-all duration-300 border-l-4 border-purple-500">
                    <div class="w-16 h-16 bg-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-bullhorn text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Département Marketing</h3>
                    <p class="text-gray-600 mb-6">Communication, branding et stratégie marketing</p>
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-purple-500 mr-3 text-xs"></i>
                            <span>2 postes ouverts</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-purple-500 mr-3 text-xs"></i>
                            <span>Marketing Digital</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-purple-500 mr-3 text-xs"></i>
                            <span>Content Manager</span>
                        </div>
                    </div>
                    <a href="{{ route('offres') }}#offres-marketing" class="inline-flex items-center text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('offres') }}" class="bg-custom-yellow text-white px-8 py-3 rounded-full font-semibold hover:bg-custom-yellow-dark transition-colors inline-flex items-center">
                    <i class="fas fa-briefcase mr-2"></i>
                    Voir toutes nos offres d'emploi
                </a>
            </div>
        </div>
    </section>

    <!-- Section Tarifs -->
    <section id="tarifs" class="py-0 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Titre principal -->
            <div class="text-center mb-16">
                <h2 class="text-5xl lg:text-6xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Vous ne rêvez pas!</span>
                    <!-- Ligne décorative sous "rêvez" -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-red-400 to-pink-500 rounded-full"></div>
                </h2>
            </div>

            <!-- Toggle Annuel/Mensuel -->
            <div class="flex justify-center mb-16">
                <div class="bg-gray-100 rounded-full p-1 flex items-center">
                    <button id="toggle-annuel" class="px-8 py-3 rounded-full font-semibold text-white bg-custom-yellow transition-all duration-300">
                        Annuel
                    </button>
                    <button id="toggle-mensuel" class="px-8 py-3 rounded-full font-semibold text-gray-700 hover:text-gray-900 transition-all duration-300">
                        Mensuel
                    </button>
                </div>
            </div>

            <!-- Cartes de tarifs -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Carte 1: Une App Gratuite -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="h-2 bg-blue-500"></div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Une App Gratuite</h3>
                        <div class="mb-6">
                            <span class="text-4xl font-bold text-blue-600">0 FCFA</span>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">Une app, un nombre illimité d'utilisateurs</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">TooAuto Pro</span>
                            </li>
                        </ul>
                        <button class="w-full bg-custom-yellow text-white py-3 px-6 rounded-xl font-semibold hover:bg-custom-yellow-dark transition-colors">
                            DÉMARRER MAINTENANT
                        </button>
                    </div>
                </div>

                <!-- Carte 2: Standard -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="h-2 bg-red-500"></div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Standard</h3>
                        <div class="mb-6">
                            <div class="flex items-baseline">
                                <span class="text-4xl font-bold text-red-600">7,25 FCFA</span>
                                <span class="text-gray-700 ml-2">/ mois</span>
                            </div>
                            <div class="mt-2">
                                <span class="text-red-600 line-through text-lg">8,95 €*</span>
                            </div>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">Toutes les apps</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">TooAuto Pro</span>
                            </li>
                        </ul>
                        <div class="space-y-3">
                            <button class="w-full bg-custom-yellow text-white py-3 px-6 rounded-xl font-semibold hover:bg-custom-yellow-dark transition-colors">
                                ACHETER MAINTENANT
                            </button>
                            <button class="w-full bg-gray-200 text-gray-700 py-3 px-6 rounded-xl font-semibold hover:bg-gray-300 transition-colors">
                                ESSAI GRATUIT
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Carte 3: Personnalisé -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="h-2 bg-green-500"></div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Personnalisé</h3>
                        <div class="mb-6">
                            <div class="flex items-baseline">
                                <span class="text-4xl font-bold text-green-600">10,90 FCFA</span>
                                <span class="text-gray-700 ml-2">/ mois</span>
                            </div>
                            <div class="mt-2">
                                <span class="text-green-600 line-through text-lg">13,60 FCFA*</span>
                            </div>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">Toutes les apps</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">TooAuto Pro / Odoo.sh** / On-premise</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">Odoo Studio</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">Pluri-entreprises</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span class="text-gray-700">API externe(s)</span>
                            </li>
                        </ul>
                        <div class="space-y-3">
                            <button class="w-full bg-custom-yellow text-white py-3 px-6 rounded-xl font-semibold hover:bg-custom-yellow-dark transition-colors">
                                ACHETER MAINTENANT
                            </button>
                            <button class="w-full bg-gray-200 text-gray-700 py-3 px-6 rounded-xl font-semibold hover:bg-gray-300 transition-colors">
                                ESSAI GRATUIT
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Valeurs ajoutées -->
    <section class="py-20 bg-gray-50 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Valeurs ajoutées</span>
                    <!-- Ligne décorative principale -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 rounded-full"></div>
                    <!-- Ligne décorative secondaire -->
                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-1/2 h-1.5 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full"></div>
                </h2>
                <p class="text-xl text-gray-600">Pourquoi choisir TOOAUTO PRO ?</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Simplicité</h3>
                                <p class="text-gray-600">Toutes les étapes de gestion d'un véhicule réunies sur une seule plateforme mobile.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shield-alt text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Intégrité</h3>
                                <p class="text-gray-600">Image unique, intègre et cohérente de tous les aspects de votre activité automobile.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-cloud text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Déploiement web</h3>
                                <p class="text-gray-600">Système 100% web accessible en ligne depuis une simple connexion Internet.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-orange-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-headset text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Accompagnement</h3>
                                <p class="text-gray-600">Notre équipe vous accompagne avec des conseils, démonstrations vidéo et support.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="bg-white rounded-3xl p-8 shadow-2xl">
                        <div class="text-center">
                            <i class="fas fa-chart-line text-6xl text-blue-600 mb-6"></i>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Évolutivité permanente</h3>
                            <p class="text-gray-600 mb-6">TOOAUTO PRO évolue constamment avec de nouvelles mises à jour offertes à nos clients.</p>
                            <div class="bg-blue-50 rounded-xl p-4">
                                <p class="text-blue-800 font-semibold">Adaptabilité totale</p>
                                <p class="text-blue-700 text-sm">Intégration de toutes les modifications souhaitées par le client</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Partenaires -->
    <section id="partenaires" class="py-20 bg-white relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Nos partenaires</span>
                    <!-- Ligne décorative principale -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 rounded-full"></div>
                    <!-- Ligne décorative secondaire -->
                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-3/5 h-1.5 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full"></div>
                </h2>
                <p class="text-xl text-gray-600">Des professionnels certifiés pour vous accompagner</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8">
                <!-- Logos des partenaires -->
                <div class="bg-gray-100 rounded-xl p-6 flex items-center justify-center hover:bg-gray-200 transition-colors border border-gray-200">
                    <i class="fas fa-car text-3xl text-gray-600"></i>
                </div>
                <div class="bg-gray-100 rounded-xl p-6 flex items-center justify-center hover:bg-gray-200 transition-colors border border-gray-200">
                    <i class="fas fa-tools text-3xl text-gray-600"></i>
                </div>
                <div class="bg-gray-100 rounded-xl p-6 flex items-center justify-center hover:bg-gray-200 transition-colors border border-gray-200">
                    <i class="fas fa-shield-alt text-3xl text-gray-600"></i>
                </div>
                <div class="bg-gray-100 rounded-xl p-6 flex items-center justify-center hover:bg-gray-200 transition-colors border border-gray-200">
                    <i class="fas fa-gas-pump text-3xl text-gray-600"></i>
                </div>
                <div class="bg-gray-100 rounded-xl p-6 flex items-center justify-center hover:bg-gray-200 transition-colors border border-gray-200">
                    <i class="fas fa-warehouse text-3xl text-gray-600"></i>
                </div>
                <div class="bg-gray-100 rounded-xl p-6 flex items-center justify-center hover:bg-gray-200 transition-colors border border-gray-200">
                    <i class="fas fa-cog text-3xl text-gray-600"></i>
                </div>
            </div>

            <div class="text-center mt-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Devenez partenaire</h3>
                <p class="text-gray-600 mb-6">Rejoignez notre réseau de professionnels certifiés et bénéficiez d'une visibilité accrue.</p>
                <a href="#contact" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-semibold transition-colors">
                    Nous contacter
                </a>
            </div>
        </div>
    </section>

    <!-- Section Témoignages -->
    <section id="temoignages" class="py-20 bg-gray-50 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Ils nous font</span>
                    <span class="block font-handwriting text-gradient">confiance</span>
                    <!-- Ligne décorative principale -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 rounded-full"></div>
                    <!-- Ligne décorative sous "confiance" -->
                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-2/3 h-1.5 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full"></div>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Découvrez ce que nos utilisateurs disent de TOOAUTO PRO
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-lg card-hover">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                            M
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Marc Dubois</h4>
                            <p class="text-gray-600 text-sm">Propriétaire de 3 véhicules</p>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600">"TOOAUTO PRO a révolutionné ma gestion automobile. Tout est centralisé et je peux suivre l'entretien de mes véhicules facilement."</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-lg card-hover">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                            S
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Sophie Martin</h4>
                            <p class="text-gray-600 text-sm">Conductrice quotidienne</p>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600">"L'interface est intuitive et les fonctionnalités sont parfaites. Je recommande vivement pour tous les automobilistes."</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-lg card-hover">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                            P
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Pierre Leroy</h4>
                            <p class="text-gray-600 text-sm">Gérant de garage</p>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600">"En tant que partenaire, TOOAUTO PRO nous permet de mieux servir nos clients et d'optimiser notre planning."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section FAQ -->
    <section class="py-20 bg-white relative z-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Questions fréquentes</span>
                    <!-- Ligne décorative principale -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 rounded-full"></div>
                    <!-- Ligne décorative secondaire -->
                    <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-2/3 h-1.5 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full"></div>
                </h2>
                <p class="text-xl text-gray-600">Trouvez rapidement les réponses à vos questions</p>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl p-6 shadow-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Comment fonctionne TOOAUTO PRO ?</h3>
                    <p class="text-gray-600">TOOAUTO PRO est une application mobile qui centralise la gestion de vos véhicules. Vous pouvez y stocker toutes les informations importantes, suivre l'entretien et vous connecter avec des professionnels du secteur.</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">L'application est-elle gratuite ?</h3>
                    <p class="text-gray-600">Nous proposons une version gratuite avec des fonctionnalités de base et une version premium avec des fonctionnalités avancées et un support prioritaire.</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Mes données sont-elles sécurisées ?</h3>
                    <p class="text-gray-600">Absolument. TOOAUTO PRO est hébergé dans un serveur sécurisé dans un Datacenter hautement disponible avec sauvegarde automatique des données.</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Comment devenir partenaire ?</h3>
                    <p class="text-gray-600">Pour devenir partenaire, contactez-nous via notre formulaire de contact. Nous étudierons votre demande et vous accompagnerons dans l'intégration.</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">L'application fonctionne-t-elle hors ligne ?</h3>
                    <p class="text-gray-600">TOOAUTO PRO nécessite une connexion Internet pour synchroniser vos données et accéder aux fonctionnalités de mise en relation avec les professionnels.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Contact -->
    <section id="contact" class="py-0 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                <span class="font-handwriting">Contactez-nous</span>
                <!-- Ligne décorative principale -->
                <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 rounded-full"></div>
                <!-- Ligne décorative secondaire -->
                <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-3/4 h-1.5 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full"></div>
            </h2>
            <p class="text-xl text-gray-600 mb-12">
                Une question ? Un projet ? N'hésitez pas à nous contacter
            </p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Informations de contact</h3>

                    <div class="space-y-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-envelope text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Email</h4>
                                <p class="text-gray-600">contact@tooauto-pro.com</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-phone text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Téléphone</h4>
                                <p class="text-gray-600">+33 1 23 45 67 89</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Adresse</h4>
                                <p class="text-gray-600">123 Rue de l'Innovation<br>75001 Paris, France</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Suivez-nous</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white hover:bg-blue-700 transition-colors">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-blue-400 rounded-xl flex items-center justify-center text-white hover:bg-blue-500 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-blue-800 rounded-xl flex items-center justify-center text-white hover:bg-blue-900 transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Envoyez-nous un message</h3>

                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Prénom</label>
                                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Sujet</label>
                                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option>Demande d'information</option>
                                    <option>Devenir partenaire</option>
                                    <option>Support technique</option>
                                    <option>Autre</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Votre message..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors">
                            Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection


