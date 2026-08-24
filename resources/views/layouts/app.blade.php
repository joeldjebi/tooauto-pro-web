<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TOOAUTO PRO - Plateforme professionnelle de gestion automobile pour flottes, garages et partenaires.">
    <title>@yield('title', 'TOOAUTO PRO - Gestion automobile intelligente')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Inter+Tight:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script defer src="{{ asset('js/site.js') }}"></script>
</head>
<body class="site-body">
    <nav class="site-nav" id="mainNav">
        <div class="nav-inner">
            <a href="{{ route('home') }}" class="brand-link" aria-label="TOOAUTO PRO Accueil">
                <img src="{{ asset('images/logo_tooauto_pro.png') }}" alt="TOOAUTO PRO">
            </a>

            <div class="nav-links">
                <a href="{{ route('home') }}#accueil">Accueil</a>
                <a href="{{ route('home') }}#fonctionnalites">Solution</a>
                <a href="{{ route('home') }}#tarifs">Tarifs</a>
                <a href="{{ route('home') }}#partenaires">Partenaires</a>
                <a href="{{ route('offres') }}">Carrières</a>
                <a href="{{ route('home') }}#contact">Contact</a>
            </div>

            <div class="nav-actions">
                <a href="{{ route('home') }}#contact" class="nav-cta">Demander une démo</a>
                <button class="mobile-menu-button" type="button" aria-label="Ouvrir le menu" aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <div class="mobile-menu hidden">
            <a href="{{ route('home') }}#accueil">Accueil</a>
            <a href="{{ route('home') }}#fonctionnalites">Solution</a>
            <a href="{{ route('home') }}#tarifs">Tarifs</a>
            <a href="{{ route('home') }}#partenaires">Partenaires</a>
            <a href="{{ route('offres') }}">Carrières</a>
            <a href="{{ route('home') }}#contact">Contact</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div>
                <img src="{{ asset('images/logo_tooauto_pro.png') }}" alt="TOOAUTO PRO" class="footer-logo">
                <p>La plateforme automobile pensée pour les équipes qui veulent piloter leurs véhicules, opérations et partenaires avec précision.</p>
            </div>
            <div>
                <h4>Produit</h4>
                <a href="{{ route('home') }}#fonctionnalites">Solution</a>
                <a href="{{ route('home') }}#tarifs">Tarifs</a>
                <a href="{{ route('home') }}#partenaires">Partenaires</a>
                <a href="{{ route('home') }}#faq">FAQ</a>
            </div>
            <div>
                <h4>Entreprise</h4>
                <a href="{{ route('offres') }}">Carrières</a>
                <a href="{{ route('home') }}#contact">Contact</a>
                <a href="mailto:contact@tooauto-pro.com">contact@tooauto-pro.com</a>
            </div>
            <div>
                <h4>Ressources</h4>
                <a href="{{ route('home') }}#a-propos">Méthode</a>
                <a href="{{ route('home') }}#produit">Aperçu produit</a>
                <a href="{{ route('home') }}#contact">Demander une démo</a>
            </div>
        </div>
        <div class="footer-bottom">© {{ date('Y') }} TOOAUTO PRO. Tous droits réservés.</div>
    </footer>
</body>
</html>
