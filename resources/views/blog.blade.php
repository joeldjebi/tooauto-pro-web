@extends('layouts.app')

@section('title', 'Blog - TOOAUTO PRO')

@section('content')
    <!-- Hero Section Blog -->
    <section class="bg-gradient-to-r from-blue-600 to-purple-600 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Blog & Actualités</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Restez informés des dernières nouvelles du secteur automobile, des conseils d'experts et des mises à jour de TOOAUTO PRO.
            </p>
        </div>
    </section>

    <!-- Filtres et Recherche -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filtres par catégorie -->
            <div class="flex flex-wrap justify-center gap-4 mb-8">
                <button class="filter-btn active bg-blue-600 text-white px-6 py-2 rounded-full font-medium transition-colors" data-category="all">
                    Tous
                </button>
                <button class="filter-btn bg-white text-gray-700 px-6 py-2 rounded-full font-medium hover:bg-blue-50 transition-colors" data-category="entretien">
                    Entretien
                </button>
                <button class="filter-btn bg-white text-gray-700 px-6 py-2 rounded-full font-medium hover:bg-blue-50 transition-colors" data-category="ecologie">
                    Écologie
                </button>
                <button class="filter-btn bg-white text-gray-700 px-6 py-2 rounded-full font-medium hover:bg-blue-50 transition-colors" data-category="technologie">
                    Technologie
                </button>
                <button class="filter-btn bg-white text-gray-700 px-6 py-2 rounded-full font-medium hover:bg-blue-50 transition-colors" data-category="securite">
                    Sécurité
                </button>
            </div>

            <!-- Barre de recherche -->
            <div class="max-w-md mx-auto">
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Rechercher un article..." class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Grille des Articles -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="articlesGrid">
                <!-- Article 1 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="entretien" data-title="guide entretien automobile">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-car text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Entretien</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>15 Mars 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>5 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/guide-entretien-automobile" class="hover:text-blue-600 transition-colors">
                                Guide complet de l'entretien automobile
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Découvrez les bonnes pratiques pour maintenir votre véhicule en parfait état et éviter les pannes coûteuses.
                        </p>
                        <a href="/blog/guide-entretien-automobile" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 2 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="ecologie" data-title="mobilite electrique tendances">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center">
                            <i class="fas fa-leaf text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Écologie</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>12 Mars 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>4 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/mobilite-electrique-tendances-2024" class="hover:text-blue-600 transition-colors">
                                Mobilité électrique : les tendances 2024
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Les véhicules électriques prennent le dessus. Voici ce que vous devez savoir sur cette révolution automobile.
                        </p>
                        <a href="/blog/mobilite-electrique-tendances-2024" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 3 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="technologie" data-title="ia automobile revolution">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center">
                            <i class="fas fa-cog text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-purple-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Technologie</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>10 Mars 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>6 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/ia-automobile-revolution" class="hover:text-blue-600 transition-colors">
                                L'IA dans l'automobile : révolution en cours
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            L'intelligence artificielle transforme l'industrie automobile. Découvrez les innovations qui changent la donne.
                        </p>
                        <a href="/blog/ia-automobile-revolution" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 4 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="securite" data-title="securite routiere conseils">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-red-500 to-orange-600 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Sécurité</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>8 Mars 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>7 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/securite-routiere-conseils" class="hover:text-blue-600 transition-colors">
                                Sécurité routière : conseils essentiels
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Les règles d'or pour une conduite sûre et responsable sur toutes les routes.
                        </p>
                        <a href="/blog/securite-routiere-conseils" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 5 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="entretien" data-title="diagnostic vehicule">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center">
                            <i class="fas fa-tools text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-indigo-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Entretien</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>5 Mars 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>8 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/diagnostic-vehicule" class="hover:text-blue-600 transition-colors">
                                Diagnostic véhicule : comprendre les codes d'erreur
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Apprenez à décoder les messages d'erreur de votre véhicule et à identifier les problèmes courants.
                        </p>
                        <a href="/blog/diagnostic-vehicule" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 6 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="technologie" data-title="connectivite vehicule">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                            <i class="fas fa-wifi text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-cyan-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Technologie</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>3 Mars 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>5 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/connectivite-vehicule" class="hover:text-blue-600 transition-colors">
                                Connectivité véhicule : le futur est là
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Découvrez comment la connectivité transforme votre expérience de conduite au quotidien.
                        </p>
                        <a href="/blog/connectivite-vehicule" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 7 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="ecologie" data-title="carburants alternatifs">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center">
                            <i class="fas fa-gas-pump text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-emerald-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Écologie</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>1 Mars 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>6 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/carburants-alternatifs" class="hover:text-blue-600 transition-colors">
                                Carburants alternatifs : au-delà de l'électrique
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Explorez les différentes options de carburants alternatifs pour réduire votre impact environnemental.
                        </p>
                        <a href="/blog/carburants-alternatifs" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 8 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="securite" data-title="assurance automobile">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-yellow-500 to-orange-600 flex items-center justify-center">
                            <i class="fas fa-file-contract text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-yellow-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Sécurité</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>28 Février 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>4 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/assurance-automobile" class="hover:text-blue-600 transition-colors">
                                Assurance automobile : guide complet
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Tout ce que vous devez savoir pour choisir la meilleure assurance pour votre véhicule.
                        </p>
                        <a href="/blog/assurance-automobile" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 9 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="technologie" data-title="voiture autonome">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-robot text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-violet-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Technologie</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>25 Février 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>9 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/voiture-autonome" class="hover:text-blue-600 transition-colors">
                                Voiture autonome : état des lieux 2024
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Où en sommes-nous de la voiture autonome ? Découvrez les avancées et les défis restants.
                        </p>
                        <a href="/blog/voiture-autonome" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 10 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="entretien" data-title="reparation domicile">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-teal-500 to-cyan-600 flex items-center justify-center">
                            <i class="fas fa-home text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-teal-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Entretien</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>22 Février 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>7 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/reparation-domicile" class="hover:text-blue-600 transition-colors">
                                Réparation à domicile : services innovants
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Les nouveaux services de réparation automobile qui viennent à votre domicile.
                        </p>
                        <a href="/blog/reparation-domicile" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 11 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="ecologie" data-title="recyclage vehicule">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-lime-500 to-green-600 flex items-center justify-center">
                            <i class="fas fa-recycle text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-lime-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Écologie</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>20 Février 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>5 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/recyclage-vehicule" class="hover:text-blue-600 transition-colors">
                                Recyclage véhicule : l'économie circulaire
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Comment les véhicules en fin de vie contribuent à l'économie circulaire et à la protection de l'environnement.
                        </p>
                        <a href="/blog/recyclage-vehicule" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Article 12 -->
                <article class="article-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover" data-category="securite" data-title="cybersecurite vehicule">
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-gray-500 to-slate-600 flex items-center justify-center">
                            <i class="fas fa-lock text-6xl text-white opacity-80"></i>
                        </div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-gray-600 text-white text-xs font-semibold px-3 py-1 rounded-full">Sécurité</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>18 Février 2024</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>8 min de lecture</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="/blog/cybersecurite-vehicule" class="hover:text-blue-600 transition-colors">
                                Cybersécurité véhicule : nouveaux défis
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Avec la connectivité croissante, la cybersécurité automobile devient un enjeu majeur.
                        </p>
                        <a href="/blog/cybersecurite-vehicule" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                            Lire la suite
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </article>
            </div>

            <!-- Pagination -->
            <div class="flex justify-center mt-12">
                <nav class="flex items-center space-x-2">
                    <a href="#" class="px-3 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <a href="#" class="px-3 py-2 bg-blue-600 text-white rounded-lg">1</a>
                    <a href="#" class="px-3 py-2 text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">2</a>
                    <a href="#" class="px-3 py-2 text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">3</a>
                    <span class="px-3 py-2 text-gray-500">...</span>
                    <a href="#" class="px-3 py-2 text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">12</a>
                    <a href="#" class="px-3 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </nav>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Restez connectés !</h2>
            <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                Recevez nos derniers articles, conseils d'experts et actualités du secteur automobile directement dans votre boîte mail.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                <input type="email" placeholder="Votre adresse email" class="flex-1 px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                <button class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    S'abonner
                </button>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const articles = document.querySelectorAll('.article-card');
    const searchInput = document.getElementById('searchInput');

    // Filtrage par catégorie
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.dataset.category;

            // Mise à jour des boutons actifs
            filterBtns.forEach(b => b.classList.remove('active', 'bg-blue-600', 'text-white'));
            filterBtns.forEach(b => b.classList.add('bg-white', 'text-gray-700'));
            this.classList.add('active', 'bg-blue-600', 'text-white');
            this.classList.remove('bg-white', 'text-gray-700');

            // Filtrage des articles
            articles.forEach(article => {
                if (category === 'all' || article.dataset.category === category) {
                    article.style.display = 'block';
                } else {
                    article.style.display = 'none';
                }
            });
        });
    });

    // Recherche en temps réel
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();

        articles.forEach(article => {
            const title = article.dataset.title.toLowerCase();
            const content = article.textContent.toLowerCase();

            if (title.includes(searchTerm) || content.includes(searchTerm)) {
                article.style.display = 'block';
            } else {
                article.style.display = 'none';
            }
        });
    });

    // Animation au scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
            }
        });
    }, observerOptions);

    articles.forEach(article => {
        observer.observe(article);
    });
});
</script>
@endpush
