@extends('layouts.app')

@section('title', $article->title ?? 'Article' . ' - Blog TOOAUTO PRO')

@section('content')
    <!-- Hero Section Article -->
    <section class="bg-gradient-to-r from-blue-600 to-purple-600 py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="mb-6">
                <a href="/blog" class="inline-flex items-center text-blue-100 hover:text-white transition-colors mb-4">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour au blog
                </a>
                <span class="bg-white/20 text-white text-sm font-semibold px-3 py-1 rounded-full">
                    {{ $article->category ?? 'Technologie' }}
                </span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                {{ $article->title ?? 'L\'IA dans l\'automobile : révolution en cours' }}
            </h1>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 text-blue-100">
                <div class="flex items-center">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    <span>{{ $article->date ?? '10 Mars 2024' }}</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-clock mr-2"></i>
                    <span>{{ $article->reading_time ?? '6 min de lecture' }}</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user mr-2"></i>
                    <span>{{ $article->author ?? 'Équipe TOOAUTO PRO' }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Contenu Principal -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg max-w-none">
                <!-- Image de l'article -->
                <div class="mb-8">
                    <div class="w-full h-64 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-car text-6xl text-white opacity-80"></i>
                    </div>
                </div>

                <!-- Introduction -->
                <div class="mb-8">
                    <p class="text-xl text-gray-600 leading-relaxed">
                        L'intelligence artificielle révolutionne l'industrie automobile à une vitesse fulgurante.
                        Des véhicules autonomes aux systèmes d'assistance avancés, l'IA transforme notre façon
                        de concevoir, produire et utiliser les automobiles.
                    </p>
                </div>

                <!-- Contenu de l'article -->
                <div class="space-y-6">
                    <h2 class="text-2xl font-bold text-gray-900">L'IA dans la conception automobile</h2>
                    <p class="text-gray-700 leading-relaxed">
                        Les ingénieurs utilisent désormais l'intelligence artificielle pour optimiser la conception
                        des véhicules. L'IA analyse des millions de données pour créer des formes plus aérodynamiques,
                        des matériaux plus légers et des structures plus sûres.
                    </p>

                    <h3 class="text-xl font-semibold text-gray-900">Optimisation aérodynamique</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Grâce à l'IA, les constructeurs peuvent simuler des milliers de variations de formes
                        en quelques heures, réduisant considérablement le temps de développement et améliorant
                        l'efficacité énergétique.
                    </p>

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-r-lg my-6">
                        <h4 class="font-semibold text-blue-900 mb-2">💡 Le saviez-vous ?</h4>
                        <p class="text-blue-800">
                            L'IA a permis de réduire la consommation de carburant de 15% en moyenne
                            grâce à l'optimisation aérodynamique des véhicules modernes.
                        </p>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900">Systèmes d'assistance à la conduite</h2>
                    <p class="text-gray-700 leading-relaxed">
                        Les systèmes d'assistance à la conduite (ADAS) représentent l'une des applications
                        les plus visibles de l'IA dans l'automobile. Ces technologies utilisent des caméras,
                        des radars et des capteurs pour analyser l'environnement en temps réel.
                    </p>

                    <h3 class="text-xl font-semibold text-gray-900">Fonctionnalités principales</h3>
                    <ul class="list-disc list-inside text-gray-700 space-y-2">
                        <li><strong>Freinage automatique d'urgence :</strong> Détection automatique des obstacles et freinage en cas de collision imminente</li>
                        <li><strong>Maintien de voie :</strong> Assistance au maintien du véhicule dans sa voie de circulation</li>
                        <li><strong>Adaptation de vitesse :</strong> Régulation automatique de la vitesse selon le trafic</li>
                        <li><strong>Surveillance de l'angle mort :</strong> Détection des véhicules dans les zones non visibles</li>
                    </ul>

                    <h2 class="text-2xl font-bold text-gray-900">Véhicules autonomes</h2>
                    <p class="text-gray-700 leading-relaxed">
                        L'objectif ultime de l'IA dans l'automobile reste le véhicule entièrement autonome.
                        Cette technologie complexe nécessite une combinaison de plusieurs types d'intelligence artificielle.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-8">
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Niveaux d'autonomie</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span>Niveau 1 :</span>
                                    <span class="text-blue-600">Assistance</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Niveau 2 :</span>
                                    <span class="text-blue-600">Automatisation partielle</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Niveau 3 :</span>
                                    <span class="text-blue-600">Automatisation conditionnelle</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Niveau 4 :</span>
                                    <span class="text-blue-600">Automatisation élevée</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Niveau 5 :</span>
                                    <span class="text-blue-600">Automatisation complète</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Technologies clés</h4>
                            <ul class="text-sm space-y-1 text-gray-700">
                                <li>• Vision par ordinateur</li>
                                <li>• Apprentissage profond</li>
                                <li>• Traitement du langage naturel</li>
                                <li>• Planification de trajectoire</li>
                                <li>• Fusion de capteurs</li>
                            </ul>
                        </div>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900">Maintenance prédictive</h2>
                    <p class="text-gray-700 leading-relaxed">
                        L'IA révolutionne également la maintenance automobile en permettant la détection
                        précoce des problèmes avant qu'ils ne deviennent critiques.
                    </p>

                    <h3 class="text-xl font-semibold text-gray-900">Avantages de la maintenance prédictive</h3>
                    <ul class="list-disc list-inside text-gray-700 space-y-2">
                        <li>Réduction des coûts de réparation</li>
                        <li>Augmentation de la durée de vie du véhicule</li>
                        <li>Amélioration de la sécurité</li>
                        <li>Optimisation des coûts d'exploitation</li>
                    </ul>

                    <h2 class="text-2xl font-bold text-gray-900">L'avenir de l'IA automobile</h2>
                    <p class="text-gray-700 leading-relaxed">
                        L'avenir de l'IA dans l'automobile s'annonce prometteur. Les prochaines années
                        verront l'émergence de technologies encore plus avancées.
                    </p>

                    <h3 class="text-xl font-semibold text-gray-900">Tendances émergentes</h3>
                    <ul class="list-disc list-inside text-gray-700 space-y-2">
                        <li><strong>Véhicules connectés :</strong> Intégration complète avec l'écosystème numérique</li>
                        <li><strong>Personnalisation :</strong> Adaptation automatique aux préférences du conducteur</li>
                        <li><strong>Écologie :</strong> Optimisation énergétique basée sur l'IA</li>
                        <li><strong>Sécurité :</strong> Protection avancée contre les cyberattaques</li>
                    </ul>

                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 rounded-r-lg my-6">
                        <h4 class="font-semibold text-yellow-900 mb-2">🚀 Innovation TOOAUTO PRO</h4>
                        <p class="text-yellow-800">
                            Notre équipe travaille activement sur l'intégration de l'IA dans TOOAUTO PRO
                            pour offrir une expérience utilisateur encore plus intelligente et personnalisée.
                        </p>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900">Conclusion</h2>
                    <p class="text-gray-700 leading-relaxed">
                        L'intelligence artificielle transforme profondément l'industrie automobile,
                        ouvrant la voie à des véhicules plus sûrs, plus efficaces et plus intelligents.
                        Cette révolution technologique ne fait que commencer, et les années à venir
                        promettent des innovations encore plus spectaculaires.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Articles Connexes -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Articles connexes</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Article connexe 1 -->
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="w-full h-32 bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center">
                        <i class="fas fa-leaf text-3xl text-white opacity-80"></i>
                    </div>
                    <div class="p-4">
                        <span class="bg-green-600 text-white text-xs font-semibold px-2 py-1 rounded-full">Écologie</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-2 mb-2">
                            <a href="/blog/mobilite-electrique-tendances-2024" class="hover:text-blue-600 transition-colors">
                                Mobilité électrique : les tendances 2024
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm">Les véhicules électriques prennent le dessus...</p>
                    </div>
                </article>

                <!-- Article connexe 2 -->
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="w-full h-32 bg-gradient-to-br from-red-500 to-orange-600 flex items-center justify-center">
                        <i class="fas fa-shield-alt text-3xl text-white opacity-80"></i>
                    </div>
                    <div class="p-4">
                        <span class="bg-red-600 text-white text-xs font-semibold px-2 py-1 rounded-full">Sécurité</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-2 mb-2">
                            <a href="/blog/securite-routiere-conseils" class="hover:text-blue-600 transition-colors">
                                Sécurité routière : conseils essentiels
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm">Les règles d'or pour une conduite sûre...</p>
                    </div>
                </article>

                <!-- Article connexe 3 -->
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="w-full h-32 bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center">
                        <i class="fas fa-tools text-3xl text-white opacity-80"></i>
                    </div>
                    <div class="p-4">
                        <span class="bg-indigo-600 text-white text-xs font-semibold px-2 py-1 rounded-full">Entretien</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-2 mb-2">
                            <a href="/blog/diagnostic-vehicule" class="hover:text-blue-600 transition-colors">
                                Diagnostic véhicule : comprendre les codes d'erreur
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm">Apprenez à décoder les messages d'erreur...</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Restez informés !</h2>
            <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                Recevez nos derniers articles, conseils d'experts et actualités du secteur automobile
                directement dans votre boîte mail.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                <input type="email" placeholder="Votre adresse email" class="flex-1 px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                <button class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    S'abonner
                </button>
            </div>
        </div>
    </section>

    <!-- Partage Social -->
    <section class="py-12 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">Partagez cet article</h3>
            <div class="flex justify-center space-x-4">
                <a href="#" class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white hover:bg-blue-700 transition-colors">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-blue-400 rounded-xl flex items-center justify-center text-white hover:bg-blue-500 transition-colors">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-blue-800 rounded-xl flex items-center justify-center text-white hover:bg-blue-900 transition-colors">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#" class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center text-white hover:bg-green-700 transition-colors">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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

    // Observer tous les éléments d'article
    const articleElements = document.querySelectorAll('h2, h3, p, ul, .bg-blue-50, .bg-yellow-50');
    articleElements.forEach(element => {
        observer.observe(element);
    });

    // Smooth scroll pour les liens internes
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>
@endpush
