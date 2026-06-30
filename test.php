<?php

// Test simple de la page d'accueil
echo "Test de la page d'accueil...\n";

// Fonction pour gérer les vues
function view($name, $data = []) {
    $viewPath = __DIR__ . "/resources/views/{$name}.blade.php";
    
    if (!file_exists($viewPath)) {
        return "Vue {$name} non trouvée";
    }
    
    // Extraction des données pour la vue
    extract($data);
    
    // Fonction asset pour les ressources
    function asset($path) {
        return "/assets/{$path}";
    }
    
    // Fonction request pour vérifier la route actuelle
    function request() {
        return new class {
            public function routeIs($route) {
                return $route === 'home';
            }
        };
    }
    
    // Fonction app pour le locale
    function app() {
        return new class {
            public function getLocale() {
                return 'fr';
            }
        };
    }
    
    // Inclusion de la vue
    ob_start();
    include $viewPath;
    $content = ob_get_clean();
    
    return $content;
}

// Test de la vue home
echo view('home');
