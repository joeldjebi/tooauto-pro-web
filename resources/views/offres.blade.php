@extends('layouts.app')

@section('title', 'Nos offres d\'emploi - TOOAUTO PRO')

@section('content')
<!-- Section principale des offres -->
<main class="bg-white">
    <!-- Titre principal de la page -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" style="padding-top: 100px;">
            <h1 class="text-4xl lg:text-6xl font-bold text-white mb-6">
                <span class="font-handwriting">Nos offres d'emploi</span>
            </h1>
            <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
                Rejoignez l'équipe TOOAUTO PRO et participez à la révolution numérique du secteur automobile
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#offres" class="bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition-all duration-300">
                    <i class="fas fa-search mr-2"></i>
                    Voir toutes les offres
                </a>
                <a href="#departements" class="border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300">
                    <i class="fas fa-building mr-2"></i>
                    Par département
                </a>
            </div>
        </div>
    </section>

    <!-- Section de recherche et filtres -->
    <section id="recherche" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
                    Trouvez votre opportunité
                </h2>
                <p class="text-lg text-gray-600">Filtrez les offres par département, secteur ou localisation</p>
            </div>
            
            <!-- Barre de recherche et filtres -->
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mots-clés</label>
                            <input type="text" placeholder="Développeur, Manager, Vendeur..." 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Département</label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Tous les départements</option>
                                <option value="tech">Technique</option>
                                <option value="commercial">Commercial</option>
                                <option value="marketing">Marketing</option>
                                <option value="rh">Ressources Humaines</option>
                                <option value="finance">Finance</option>
                                <option value="operation">Opérations</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Localisation</label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Toutes les localisations</option>
                                <option value="abidjan">Abidjan</option>
                                <option value="yamoussoukro">Yamoussoukro</option>
                                <option value="bouake">Bouaké</option>
                                <option value="san-pedro">San-Pédro</option>
                                <option value="remote">Télétravail</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-6 text-center">
                        <button class="bg-custom-yellow text-white px-8 py-3 rounded-lg font-semibold hover:bg-custom-yellow-dark transition-colors">
                            <i class="fas fa-search mr-2"></i>
                            Rechercher
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section des offres par département -->
    <section id="departements" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Par département</span>
                    <!-- Ligne décorative -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full"></div>
                </h2>
                <p class="text-xl text-gray-600">Explorez nos opportunités par domaine d'expertise</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Département Technique -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300">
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
                    <a href="#offres-tech" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- Département Commercial -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300">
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
                    <a href="#offres-commercial" class="inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- Département Marketing -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300">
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
                    <a href="#offres-marketing" class="inline-flex items-center text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- Département RH -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-orange-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Ressources Humaines</h3>
                    <p class="text-gray-600 mb-6">Recrutement, formation et développement des talents</p>
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-orange-500 mr-3 text-xs"></i>
                            <span>1 poste ouvert</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-orange-500 mr-3 text-xs"></i>
                            <span>RH Generaliste</span>
                        </div>
                    </div>
                    <a href="#offres-rh" class="inline-flex items-center text-orange-600 font-semibold hover:text-orange-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- Département Finance -->
                <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-red-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-calculator text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Département Finance</h3>
                    <p class="text-gray-600 mb-6">Comptabilité, contrôle de gestion et finance</p>
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-red-500 mr-3 text-xs"></i>
                            <span>2 postes ouverts</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-red-500 mr-3 text-xs"></i>
                            <span>Comptable</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-red-500 mr-3 text-xs"></i>
                            <span>Contrôleur de gestion</span>
                        </div>
                    </div>
                    <a href="#offres-finance" class="inline-flex items-center text-red-600 font-semibold hover:text-red-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <!-- Département Opérations -->
                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-2xl p-8 hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-indigo-600 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-cogs text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Département Opérations</h3>
                    <p class="text-gray-600 mb-6">Gestion des processus et optimisation opérationnelle</p>
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-indigo-500 mr-3 text-xs"></i>
                            <span>3 postes ouverts</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-indigo-500 mr-3 text-xs"></i>
                            <span>Chef de projet</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-indigo-500 mr-3 text-xs"></i>
                            <span>Analyste process</span>
                        </div>
                    </div>
                    <a href="#offres-operations" class="inline-flex items-center text-indigo-600 font-semibold hover:text-indigo-700 transition-colors">
                        Voir les offres
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section des offres d'emploi -->
    <section id="offres" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 relative">
                    <span class="font-handwriting">Offres d'emploi</span>
                    <!-- Ligne décorative -->
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-green-400 to-blue-500 rounded-full"></div>
                </h2>
                <p class="text-xl text-gray-600">Découvrez toutes nos opportunités de carrière</p>
            </div>

            <!-- Offres par département -->
            <div class="space-y-16">
                <!-- Offres Technique -->
                <div id="offres-tech">
                    <h3 class="text-2xl font-bold text-gray-900 mb-8 flex items-center">
                        <i class="fas fa-code text-blue-600 mr-3"></i>
                        Département Technique
                    </h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Offre 1 -->
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-blue-500">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-xl font-semibold text-gray-900">Développeur Full-Stack Senior</h4>
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-3 py-1 rounded-full">CDI</span>
                            </div>
                            <p class="text-gray-600 mb-4">Développement d'applications web et mobiles innovantes pour le secteur automobile</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">React</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Laravel</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Node.js</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">5+ ans</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>Abidjan / Télétravail</span>
                                </div>
                                <a href="{{ route('offre.details', 'developpeur-fullstack') }}" class="bg-custom-yellow text-white px-6 py-2 rounded-lg font-semibold hover:bg-custom-yellow-dark transition-colors inline-flex items-center justify-center">
                                    Postuler
                                </a>
                            </div>
                        </div>

                        <!-- Offre 2 -->
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-blue-500">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-xl font-semibold text-gray-900">DevOps Engineer</h4>
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">CDI</span>
                            </div>
                            <p class="text-gray-600 mb-4">Gestion de l'infrastructure cloud et automatisation des déploiements</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">AWS</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Docker</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Kubernetes</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">3+ ans</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>Abidjan</span>
                                </div>
                                <a href="{{ route('offre.details', 'devops-engineer') }}" class="bg-custom-yellow text-white px-6 py-2 rounded-lg font-semibold hover:bg-custom-yellow-dark transition-colors inline-flex items-center justify-center">
                                    Postuler
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Offres Commercial -->
                <div id="offres-commercial">
                    <h3 class="text-2xl font-bold text-gray-900 mb-8 flex items-center">
                        <i class="fas fa-chart-line text-green-600 mr-3"></i>
                        Département Commercial
                    </h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Offre 1 -->
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-green-500">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-xl font-semibold text-gray-900">Commercial Senior B2B</h4>
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-3 py-1 rounded-full">CDI</span>
                            </div>
                            <p class="text-gray-600 mb-4">Développement commercial et gestion de portefeuille clients entreprises</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">B2B</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Vente</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Négociation</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">5+ ans</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>Abidjan</span>
                                </div>
                                <a href="{{ route('offre.details', 'commercial-senior') }}" class="bg-custom-yellow text-white px-6 py-2 rounded-lg font-semibold hover:bg-custom-yellow-dark transition-colors inline-flex items-center justify-center">
                                    Postuler
                                </a>
                            </div>
                        </div>

                        <!-- Offre 2 -->
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-green-500">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-xl font-semibold text-gray-900">Chargé de Partenariats</h4>
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">CDI</span>
                            </div>
                            <p class="text-gray-600 mb-4">Développement de partenariats stratégiques avec les acteurs du secteur automobile</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Partenariats</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Stratégie</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Négociation</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">3+ ans</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>Abidjan</span>
                                </div>
                                <button class="bg-custom-yellow text-white px-6 py-2 rounded-lg font-semibold hover:bg-custom-yellow-dark transition-colors">
                                    Postuler
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Offres Marketing -->
                <div id="offres-marketing">
                    <h3 class="text-2xl font-bold text-gray-900 mb-8 flex items-center">
                        <i class="fas fa-bullhorn text-purple-600 mr-3"></i>
                        Département Marketing
                    </h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Offre 1 -->
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-purple-500">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-xl font-semibold text-gray-900">Marketing Digital</h4>
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-3 py-1 rounded-full">CDI</span>
                            </div>
                            <p class="text-gray-600 mb-4">Stratégie marketing digital et gestion des campagnes publicitaires</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Digital</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">SEO</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Social Media</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">2+ ans</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>Abidjan</span>
                                </div>
                                <button class="bg-custom-yellow text-white px-6 py-2 rounded-lg font-semibold hover:bg-custom-yellow-dark transition-colors">
                                    Postuler
                                </button>
                            </div>
                        </div>

                        <!-- Offre 2 -->
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-purple-500">
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-xl font-semibold text-gray-900">Content Manager</h4>
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">CDI</span>
                            </div>
                            <p class="text-gray-600 mb-4">Création et gestion de contenu pour nos plateformes digitales</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Content</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Rédaction</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">SEO</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">2+ ans</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-sm text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>Abidjan / Télétravail</span>
                                </div>
                                <button class="bg-custom-yellow text-white px-6 py-2 rounded-lg font-semibold hover:bg-custom-yellow-dark transition-colors">
                                    Postuler
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section CTA -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                Prêt à rejoindre l'aventure TOOAUTO PRO ?
            </h2>
            <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
                Faites partie d'une équipe dynamique qui révolutionne le secteur automobile en Côte d'Ivoire
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#offres" class="bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition-all duration-300">
                    <i class="fas fa-search mr-2"></i>
                    Voir toutes les offres
                </a>
                <a href="#contact" class="border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300">
                    <i class="fas fa-envelope mr-2"></i>
                    Nous contacter
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
