<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="description" content="TOOAUTO PRO - Application mobile et service numérique dédié au secteur de l'automobile. Centralisez la gestion de vos véhicules, suivez l'entretien et connectez-vous avec des professionnels.">
    


    <title>@yield('title', 'TOOAUTO PRO - Gestion automobile intelligente')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- CSS personnalisé avec classes utilitaires -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    


    <!-- Custom CSS -->
    <style>
        /* Force le mode standards */
        html {
            box-sizing: border-box;
        }
        
        *, *:before, *:after {
            box-sizing: inherit;
        }
        
        body {
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        
        /* Classes utilitaires personnalisées */
        .bg-custom-yellow {
            background-color: #efc243 !important;
        }
        
        .hover\:bg-custom-yellow-dark:hover {
            background-color: #e6b73a !important;
        }
        
        .text-custom-yellow {
            color: #efc243 !important;
        }
        
        .border-custom-yellow {
            border-color: #efc243 !important;
        }
        

        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Header avec image de fond */
        .hero-header {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.4)), 
                        url('https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }
        
        .header-overlay {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 50%, rgba(240, 147, 251, 0.9) 100%);
        }
        
        .nav-transparent {
            background: transparent;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .nav-solid {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        
        .nav-link {
            position: relative;
            color: white;
            font-weight: 500;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
        }
        
        .nav-link:hover {
            color: #fbbf24;
            transform: translateY(-2px);
            background-color: rgba(251, 191, 36, 0.1);
            border-radius: 0.375rem;
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.2);
            padding: 0.5rem 1.25rem;
            margin: 0 0.25rem;
            border-bottom: 2px solid #fbbf24;
            font-weight: 600;
            letter-spacing: 0.025em;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: #fbbf24;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        

        
        .nav-solid .nav-link {
            color: #374151;
        }
        
        .nav-solid .nav-link:hover {
            color: #3b82f6;
            background-color: rgba(59, 130, 246, 0.1);
            border-radius: 0.375rem;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
            padding: 0.5rem 1.25rem;
            margin: 0 0.25rem;
            border-bottom: 2px solid #3b82f6;
            font-weight: 600;
        }
        
        .nav-solid .nav-link::after {
            background: #3b82f6;
        }
        
        /* Navigation par défaut (pages autres que l'accueil) */
        .nav-default {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .nav-default .nav-link {
            color: #374151;
        }
        
        .nav-default .nav-link:hover {
            color: #3b82f6;
            background-color: rgba(59, 130, 246, 0.1);
            border-radius: 0.375rem;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
            padding: 0.5rem 1.25rem;
            margin: 0 0.25rem;
            border-bottom: 2px solid #3b82f6;
            font-weight: 600;
        }
        
        .nav-default .nav-link::after {
            background: #3b82f6;
        }
        
        .logo-text {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
        }
        
        .cta-button {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1f2937;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            padding: 12px 24px;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
        }
        
        .hero-content {
            padding-top: 50px;
            position: relative;
            z-index: 2;
            min-height: calc(100vh - 120px);
            display: flex;
            align-items: center;
            padding-bottom: 60px;
        }
        
        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            line-height: 1.1;
            font-weight: 800;
        }
        
        .hero-subtitle {
            font-size: clamp(1.1rem, 2vw, 1.25rem);
            line-height: 1.6;
        }
        
        /* Ajustement pour le contenu principal */
        main {
            margin-top: 0;
            position: relative;
            z-index: 20;
            background: white;
        }
        
        /* Espacement après le header */
        .section-after-header {
            margin-top: 0;
            padding-top: 0;
        }
        
        .floating-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 3;
        }
        
        .mobile-menu {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            z-index: 999;
        }
        
        .mobile-menu a {
            color: #374151;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .mobile-menu a:hover {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            transform: translateX(4px);
            transition: all 0.3s ease;
            border-radius: 0.5rem;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.15);
            padding-left: 1.75rem;
            margin-left: 0.5rem;
            border-left: 2px solid #3b82f6;
            font-weight: 600;
            letter-spacing: 0.025em;
        }
        

        
        /* Animation des liens dans les dropdowns au survol */
        .dropdown-menu a {
            transition: all 0.3s ease;
        }
        
        .dropdown-menu a:hover {
            transform: translateX(4px);
            background-color: #f3f4f6;
            color: #3b82f6;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.15);
            border-radius: 0.5rem;
            padding-left: 1.5rem;
            margin-left: 0.25rem;
            border-left: 2px solid #3b82f6;
            font-weight: 600;
        }
        
        /* Police principale Montserrat */
        .font-montserrat {
            font-family: 'Montserrat', sans-serif;
        }
        
        /* Classes utilitaires pour Montserrat */
        .font-light {
            font-weight: 300;
        }
        
        .font-normal {
            font-weight: 400;
        }
        
        .font-medium {
            font-weight: 500;
        }
        
        .font-semibold {
            font-weight: 600;
        }
        
        .font-bold {
            font-weight: 700;
        }
        
        .font-extrabold {
            font-weight: 800;
        }
        
        .font-black {
            font-weight: 900;
        }
        
        /* Police manuscrite pour les titres */
        .font-handwriting {
            font-family: 'Dancing Script', cursive !important;
            font-weight: 600 !important;
            font-size: 80px !important;
            line-height: 1.1 !important;
        }
        
        /* Styles globaux pour Montserrat */
        body, p, h1, h2, h3, h4, h5, h6, span, div, a, button, input, textarea, select, label {
            font-family: 'Montserrat', sans-serif;
        }
        
        /* Exceptions pour les titres manuscrits - Priorité maximale */
        .font-handwriting, 
        h1.font-handwriting, 
        h2.font-handwriting, 
        h3.font-handwriting,
        span.font-handwriting {
            font-family: 'Dancing Script', cursive, serif !important;
            font-size: 80px !important;
            font-weight: 600 !important;
            line-height: 1.1 !important;
        }
        
        /* Fallback pour s'assurer que la police s'applique */
        h2 .font-handwriting {
            font-family: 'Dancing Script', cursive, serif !important;
            font-size: 80px !important;
            font-weight: 600 !important;
            line-height: 1.1 !important;
        }
        
        /* Animation des lignes décoratives */
        .title-decoration {
            animation: drawLine 1.5s ease-out forwards;
        }
        
        @keyframes drawLine {
            from {
                width: 0;
            }
            to {
                width: 100%;
            }
        }
        

        
        /* Couleur personnalisée pour les boutons */
        .bg-custom-yellow {
            background-color: #efc243 !important;
        }
        
        .hover\:bg-custom-yellow-dark:hover {
            background-color: #e6b73a !important;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-montserrat">
    <!-- Navigation - Toujours visible -->
    <nav class="fixed top-0 w-full z-50 @if(request()->routeIs('home')) nav-transparent @else nav-default @endif" id="mainNav">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <!-- <h1 class="text-3xl font-bold logo-text">TOOAUTO PRO</h1> -->
                            <img width="150" src="{{ asset('images/logo_tooauto_pro.png') }}" alt="TOOAUTO PRO" class="w-10 h-10">
                        </div>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden lg:block">
                        <div class="ml-10 flex items-baseline space-x-8">
                            <a href="{{ route('home') }}#accueil" class="nav-link px-1 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-700 border-b-2 border-blue-500' : 'text-gray-700 hover:text-blue-600' }}">Accueil</a>
                            <a href="{{ route('home') }}#fonctionnalites" class="nav-link px-1 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-700 border-b-2 border-blue-500' : 'text-gray-700 hover:text-blue-600' }}">Fonctionnalités</a>
                            <a href="{{ route('home') }}#tarifs" class="nav-link px-1 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-700 border-b-2 border-blue-500' : 'text-gray-700 hover:text-blue-600' }}">Tarifs</a>
                            <a href="{{ route('offres') }}" class="nav-link px-1 py-2 rounded-md text-sm font-medium {{ request()->routeIs('offres') ? 'bg-blue-100 text-blue-700 border-b-2 border-blue-500' : 'text-gray-700 hover:text-blue-600' }}">Nos offres</a>
                            
                            <a href="{{ route('home') }}#a-propos" class="nav-link px-1 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-700 border-b-2 border-blue-500' : 'text-gray-700 hover:text-blue-600' }}">À propos</a>
                            <a href="{{ route('home') }}#partenaires" class="nav-link px-1 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-700 border-b-2 border-blue-500' : 'text-gray-700 hover:text-blue-600' }}">Partenaires</a>
                            <a href="{{ route('home') }}#faq" class="nav-link px-1 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-700 border-b-2 border-blue-500' : 'text-gray-700 hover:text-blue-600' }}">FAQ</a>
                            
                            <a href="{{ route('home') }}#contact" class="nav-link px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-100 text-blue-700 border-b-2 border-blue-500' : 'text-gray-700 hover:text-blue-600' }}">Contact</a>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <div class="hidden lg:block">
                        <a href="{{ route('home') }}#telechargement" class="cta-button">
                            <i class="fas fa-user-plus mr-2"></i>
                            Créer une flotte
                        </a>
                    </div>


                </div>
            </div>

            
        </nav>

        <!-- Header Hero avec Navigation intégrée - Seulement sur la page d'accueil -->
        @if(request()->routeIs('home'))
        <header class="hero-header">
            <!-- Hero Content -->
            <div class="hero-content">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center min-h-screen">
                    <div class="text-left">
                        <h1 class="hero-title text-white mb-6 leading-tight">
                            Gestion automobile
                            <span class="block text-yellow-300">intelligente</span>
                        </h1>
                        <p class="hero-subtitle text-white/90 mb-8 leading-relaxed">
                            TOOAUTO PRO centralise la gestion de vos véhicules, suit l'entretien, l'historique et connecte particuliers et professionnels du secteur automobile.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="#telechargement" class="cta-button text-center transform hover:scale-105">
                                <i class="fas fa-download mr-2"></i>
                                Télécharger l'app
                            </a>
                            <a href="#fonctionnalites" class="border-2 border-white text-white hover:bg-white hover:text-gray-900 px-8 py-4 rounded-xl text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-play mr-2"></i>
                                Voir la démo
                            </a>
                        </div>
                    </div>

                    <div class="relative">
                        <!-- Carte principale avec effet glassmorphism -->
                        <div class="relative bg-white/10 backdrop-blur-xl rounded-3xl p-8 border border-white/20 shadow-2xl">
                            <!-- Header de la carte -->
                            <div class="text-center mb-8">
                                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 rounded-2xl mb-4 shadow-lg">
                                    <i class="fas fa-mobile-alt text-3xl text-white"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-2">Application Mobile</h3>
                                <p class="text-white/80 text-sm">Disponible sur iOS et Android</p>
                            </div>

                            <!-- QR Codes séparés pour iOS et Android -->
                            <div class="grid grid-cols-2 gap-6 mb-8">
                                <!-- QR Code iOS -->
                                <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-4 flex flex-col items-center shadow-xl border border-white/30">
                                    <div class="w-24 h-24 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl flex items-center justify-center mb-3 shadow-inner">
                                        <i class="fas fa-qrcode text-3xl text-gray-600"></i>
                                    </div>
                                    <div class="flex items-center mb-2">
                                        <i class="fab fa-apple text-lg text-gray-700 mr-2"></i>
                                        <span class="text-xs text-gray-700 font-semibold">iOS</span>
                                    </div>
                                    <p class="text-xs text-gray-600 text-center">Scannez pour App Store</p>
                                </div>

                                <!-- QR Code Android -->
                                <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-4 flex flex-col items-center shadow-xl border border-white/30">
                                    <div class="w-24 h-24 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl flex items-center justify-center mb-3 shadow-inner">
                                        <i class="fas fa-qrcode text-3xl text-gray-600"></i>
                                    </div>
                                    <div class="flex items-center mb-2">
                                        <i class="fab fa-google-play text-lg text-gray-700 mr-2"></i>
                                        <span class="text-xs text-gray-700 font-semibold">Android</span>
                                    </div>
                                    <p class="text-xs text-gray-600 text-center">Scannez pour Google Play</p>
                                </div>
                            </div>

                            <!-- Boutons de téléchargement espacés -->
                            <div class="space-y-6">
                                <!-- App Store -->
                                <a href="#" class="group relative overflow-hidden bg-gradient-to-r from-gray-900 to-black text-white px-6 py-4 rounded-2xl font-semibold hover:from-gray-800 hover:to-gray-900 transition-all duration-500 transform hover:scale-105 hover:shadow-2xl flex items-center justify-center w-full border border-gray-700/50">
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-purple-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    <i class="fab fa-apple text-2xl mr-4 relative z-10"></i>
                                    <div class="text-left relative z-10">
                                        <div class="text-xs text-gray-300 font-medium">Télécharger sur</div>
                                        <div class="text-sm font-bold">App Store</div>
                                    </div>
                                    <div class="absolute right-4 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2">
                                        <i class="fas fa-arrow-right text-blue-400"></i>
                                    </div>
                                </a>
                                
                                <!-- Google Play -->
                                <a href="#" class="group relative overflow-hidden bg-gradient-to-r from-gray-900 to-black text-white px-6 py-4 rounded-2xl font-semibold hover:from-gray-800 hover:to-gray-900 transition-all duration-500 transform hover:scale-105 hover:shadow-2xl flex items-center justify-center w-full border border-gray-700/50">
                                    <div class="absolute inset-0 bg-gradient-to-r from-green-500/20 to-blue-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    <i class="fab fa-google-play text-2xl mr-4 relative z-10"></i>
                                    <div class="text-left relative z-10">
                                        <div class="text-xs text-gray-300 font-medium">Disponible sur</div>
                                        <div class="text-sm font-bold">Google Play</div>
                                    </div>
                                    <div class="absolute right-4 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2">
                                        <i class="fas fa-arrow-right text-green-400"></i>
                                    </div>
                                </a>
                            </div>

                            <!-- Badge de compatibilité élégant -->
                            <div class="mt-6 text-center">
                                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 border border-white/30">
                                    <i class="fas fa-check-circle text-green-400 mr-2 text-sm"></i>
                                    <span class="text-xs text-white/90 font-medium">Compatible iOS 13+ et Android 8+</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Éléments décoratifs subtils -->
                        <div class="absolute -top-6 -right-6 w-12 h-12 bg-gradient-to-br from-blue-400/30 to-purple-400/30 rounded-full blur-xl animate-float"></div>
                        <div class="absolute -bottom-6 -left-6 w-10 h-10 bg-gradient-to-br from-pink-400/30 to-orange-400/30 rounded-full blur-xl animate-float" style="animation-delay: -2s;"></div>
                        <div class="absolute top-1/2 -right-3 w-6 h-6 bg-gradient-to-br from-green-400/20 to-blue-400/20 rounded-full blur-lg animate-float" style="animation-delay: -1s;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <a href="#fonctionnalites" class="text-white/80 hover:text-white transition-colors">
                <i class="fas fa-chevron-down text-3xl"></i>
            </a>
        </div>
    </header>
    @endif

    <!-- Main Content -->
    <main class="relative z-10 bg-white">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-2xl font-bold text-gradient mb-4">TOOAUTO PRO</h3>
                    <p class="text-gray-300 mb-4">Votre partenaire de confiance pour la gestion automobile intelligente. Centralisez, gérez et optimisez l'expérience de vos véhicules.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Produit</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}#fonctionnalites" class="text-gray-300 hover:text-white transition-colors">Fonctionnalités</a></li>
                        <li><a href="{{ route('home') }}#tarifs" class="text-gray-300 hover:text-white transition-colors">Tarifs</a></li>
                        <li><a href="{{ route('home') }}#telechargement" class="text-gray-300 hover:text-white transition-colors">Téléchargement</a></li>
                        <li><a href="{{ route('offres') }}" class="text-gray-300 hover:text-white transition-colors">Offres d'emploi</a></li>
                        <li><a href="{{ route('home') }}#contact" class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}#contact" class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                        <li><a href="{{ route('home') }}#faq" class="text-gray-300 hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="{{ route('home') }}#videos" class="text-gray-300 hover:text-white transition-colors">Vidéos</a></li>
                        <li><a href="{{ route('home') }}#temoignages" class="text-gray-300 hover:text-white transition-colors">Témoignages</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400">&copy; 2024 TOOAUTO PRO. Tous droits réservés.</p>
            </div>
        </div>
    </footer>


</body>
</html>
