@extends('layouts.app')

@section('title', $offre['titre'] . ' - TOOAUTO PRO')

@section('content')
<!-- Titre principal de la page -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 bg-white/20 rounded-full text-white/90 text-sm font-medium mb-6">
                <i class="fas fa-briefcase mr-2"></i>
                {{ $offre['departement'] }}
            </div>
            <h1 class="text-4xl lg:text-6xl font-bold text-white mb-6">
                {{ $offre['titre'] }}
            </h1>
            <div class="flex flex-wrap justify-center gap-4 text-white/90 mb-8">
                <div class="flex items-center">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    <span>{{ $offre['localisation'] }}</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-clock mr-2"></i>
                    <span>{{ $offre['type_contrat'] }}</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-star mr-2"></i>
                    <span>{{ $offre['experience'] }}</span>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#postuler" class="bg-custom-yellow text-white px-8 py-3 rounded-full font-semibold hover:bg-custom-yellow-dark transition-colors inline-flex items-center">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Postuler maintenant
                </a>
                <a href="{{ route('offres') }}" class="border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour aux offres
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Contenu principal -->
<main class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Colonne principale -->
            <div class="lg:col-span-2 space-y-12">
                <!-- Description du poste -->
                <section>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                        Description du poste
                    </h2>
                    <div class="bg-gray-50 rounded-2xl p-8">
                        <p class="text-lg text-gray-700 leading-relaxed">
                            {{ $offre['description'] }}
                        </p>
                    </div>
                </section>

                <!-- Missions -->
                <section>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-tasks text-green-600 mr-3"></i>
                        Missions principales
                    </h2>
                    <div class="bg-white rounded-2xl border border-gray-200 p-8">
                        <ul class="space-y-4">
                            @foreach($offre['missions'] as $mission)
                            <li class="flex items-start">
                                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                </div>
                                <span class="text-gray-700">{{ $mission }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <!-- Profil recherché -->
                <section>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-user-graduate text-purple-600 mr-3"></i>
                        Profil recherché
                    </h2>
                    <div class="bg-white rounded-2xl border border-gray-200 p-8">
                        <ul class="space-y-4">
                            @foreach($offre['profil_recherche'] as $profil)
                            <li class="flex items-start">
                                <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                                    <i class="fas fa-check text-purple-600 text-sm"></i>
                                </div>
                                <span class="text-gray-700">{{ $profil }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <!-- Avantages -->
                <section>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-gift text-orange-600 mr-3"></i>
                        Avantages
                    </h2>
                    <div class="bg-white rounded-2xl border border-gray-200 p-8">
                        <ul class="space-y-4">
                            @foreach($offre['avantages'] as $avantage)
                            <li class="flex items-start">
                                <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0 mr-4 mt-1">
                                    <i class="fas fa-star text-orange-600 text-sm"></i>
                                </div>
                                <span class="text-gray-700">{{ $avantage }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Carte d'information -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Informations clés</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600">Département</span>
                            <span class="font-semibold text-gray-900">{{ $offre['departement'] }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600">Type de contrat</span>
                            <span class="font-semibold text-gray-900">{{ $offre['type_contrat'] }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600">Localisation</span>
                            <span class="font-semibold text-gray-900">{{ $offre['localisation'] }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-600">Expérience</span>
                            <span class="font-semibold text-gray-900">{{ $offre['experience'] }}</span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <span class="text-gray-600">Salaire</span>
                            <span class="font-semibold text-gray-900">{{ $offre['salaire'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- Compétences requises -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Compétences requises</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($offre['competences'] as $competence)
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $competence }}
                        </span>
                        @endforeach
                    </div>
                </div>

                <!-- CTA Postuler -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-6 text-center">
                    <h3 class="text-xl font-bold text-white mb-4">Intéressé par ce poste ?</h3>
                    <p class="text-blue-100 mb-6">Rejoignez notre équipe et participez à l'aventure TOOAUTO PRO !</p>
                    <a href="#postuler" class="bg-white text-blue-600 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition-colors inline-flex items-center w-full justify-center">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Postuler maintenant
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Postuler -->
    <section id="postuler" class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
                    Postuler à ce poste
                </h2>
                <p class="text-lg text-gray-600">Envoyez-nous votre candidature pour le poste de {{ $offre['titre'] }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8">
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                            <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lettre de motivation</label>
                        <textarea rows="6" placeholder="Présentez-vous et expliquez pourquoi ce poste vous intéresse..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">CV *</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 mb-2">Glissez-déposez votre CV ici ou</p>
                            <button type="button" class="text-blue-600 hover:text-blue-700 font-medium">
                                Parcourir les fichiers
                            </button>
                            <p class="text-sm text-gray-500 mt-2">PDF, DOC, DOCX (max 5MB)</p>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="consent" required class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="consent" class="ml-2 text-sm text-gray-700">
                            J'accepte que mes données soient traitées dans le cadre de ma candidature *
                        </label>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="bg-custom-yellow text-white px-8 py-3 rounded-full font-semibold hover:bg-custom-yellow-dark transition-colors inline-flex items-center">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Envoyer ma candidature
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection
