<?php

use Illuminate\Support\Facades\Route;

// Route principale pour la page d'accueil
Route::get('/', function() { return view('home'); })->name('home');

// Route pour la page des offres d'emploi
Route::get('/offres', function() { return view('offres'); })->name('offres');

// Route pour les détails d'une offre d'emploi
Route::get('/offres/{id}', function($id) { 
    // Simulation des données d'offre
    $offres = [
        'developpeur-fullstack' => [
            'titre' => 'Développeur Full-Stack Senior',
            'departement' => 'Technique',
            'type_contrat' => 'CDI',
            'localisation' => 'Abidjan / Télétravail',
            'experience' => '5+ ans',
            'salaire' => 'À négocier selon expérience',
            'description' => 'Nous recherchons un développeur Full-Stack Senior pour rejoindre notre équipe technique et participer au développement de nos applications web et mobiles innovantes pour le secteur automobile.',
            'missions' => [
                'Développer des fonctionnalités backend et frontend',
                'Participer à l\'architecture technique des applications',
                'Collaborer avec l\'équipe produit et design',
                'Mentorer les développeurs juniors',
                'Contribuer aux bonnes pratiques de développement'
            ],
            'competences' => [
                'React', 'Laravel', 'Node.js', 'MySQL', 'Git', 'Docker'
            ],
            'profil_recherche' => [
                'Bac+5 en informatique ou équivalent',
                'Minimum 5 ans d\'expérience en développement web',
                'Maîtrise des frameworks modernes (React, Laravel)',
                'Connaissance des bonnes pratiques DevOps',
                'Capacité à travailler en équipe agile'
            ],
            'avantages' => [
                'Télétravail possible',
                'Équipement fourni',
                'Formation continue',
                'Évolution de carrière',
                'Environnement dynamique et innovant'
            ]
        ],
        'devops-engineer' => [
            'titre' => 'DevOps Engineer',
            'departement' => 'Technique',
            'type_contrat' => 'CDI',
            'localisation' => 'Abidjan',
            'experience' => '3+ ans',
            'salaire' => 'À négocier selon expérience',
            'description' => 'Nous cherchons un DevOps Engineer pour gérer notre infrastructure cloud et automatiser nos processus de déploiement.',
            'missions' => [
                'Gérer l\'infrastructure cloud (AWS)',
                'Automatiser les déploiements',
                'Maintenir la sécurité et la performance',
                'Collaborer avec l\'équipe développement',
                'Optimiser les processus CI/CD'
            ],
            'competences' => [
                'AWS', 'Docker', 'Kubernetes', 'Jenkins', 'Terraform', 'Linux'
            ],
            'profil_recherche' => [
                'Bac+5 en informatique ou équivalent',
                'Minimum 3 ans d\'expérience en DevOps',
                'Maîtrise des outils cloud et conteneurisation',
                'Connaissance des bonnes pratiques de sécurité',
                'Expérience en automatisation'
            ],
            'avantages' => [
                'Environnement technique moderne',
                'Formation aux nouvelles technologies',
                'Participation aux projets innovants',
                'Équipe technique expérimentée',
                'Horaires flexibles'
            ]
        ],
        'commercial-senior' => [
            'titre' => 'Commercial Senior B2B',
            'departement' => 'Commercial',
            'type_contrat' => 'CDI',
            'localisation' => 'Abidjan',
            'experience' => '5+ ans',
            'salaire' => 'Salaire fixe + commissions attractives',
            'description' => 'Nous recherchons un commercial senior pour développer notre portefeuille clients entreprises et atteindre nos objectifs de croissance.',
            'missions' => [
                'Prospecter et développer de nouveaux clients B2B',
                'Gérer le portefeuille clients existant',
                'Négocier les contrats et conditions commerciales',
                'Présenter nos solutions aux prospects',
                'Collaborer avec l\'équipe marketing'
            ],
            'competences' => [
                'Vente B2B', 'Négociation', 'CRM', 'Présentation', 'Gestion client'
            ],
            'profil_recherche' => [
                'Bac+3 minimum en commerce ou équivalent',
                'Minimum 5 ans d\'expérience en vente B2B',
                'Expérience dans le secteur automobile (plus-value)',
                'Capacité de négociation et de présentation',
                'Permis de conduire obligatoire'
            ],
            'avantages' => [
                'Commissions attractives',
                'Véhicule de fonction',
                'Formation continue',
                'Évolution vers des postes de management',
                'Environnement commercial stimulant'
            ]
        ]
    ];
    
    if (!isset($offres[$id])) {
        abort(404);
    }
    
    return view('offre-details', ['offre' => $offres[$id], 'id' => $id]);
})->name('offre.details');
