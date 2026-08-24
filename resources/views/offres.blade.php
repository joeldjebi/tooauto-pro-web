@extends('layouts.app')

@section('title', 'Carrières - TOOAUTO PRO')

@section('content')
    <section class="careers-hero">
        <div>
            <span class="eyebrow">Carrières</span>
            <h1>Construire la référence automobile digitale.</h1>
            <p>Rejoignez une équipe qui transforme la gestion des véhicules, des garages et des partenaires avec des produits utiles, solides et élégants.</p>
        </div>
        <div class="careers-hero-card">
            <strong>16</strong>
            <span>postes ouverts</span>
            <small>Technique, commercial, opérations, finance et marketing.</small>
        </div>
    </section>

    <section class="jobs-filter">
        <label>
            Recherche
            <input type="text" placeholder="Développeur, commercial, projet...">
        </label>
        <label>
            Département
            <select>
                <option>Tous les départements</option>
                <option>Technique</option>
                <option>Commercial</option>
                <option>Marketing</option>
                <option>Opérations</option>
            </select>
        </label>
        <label>
            Localisation
            <select>
                <option>Toutes les localisations</option>
                <option>Abidjan</option>
                <option>Télétravail</option>
                <option>Hybride</option>
            </select>
        </label>
    </section>

    <section id="departements" class="section careers-section">
        <div class="section-heading">
            <span class="eyebrow">Équipes</span>
            <h2>Des métiers complémentaires autour d’un même produit.</h2>
            <p>Nous recherchons des profils capables de construire, vendre, opérer et faire grandir une plateforme automobile ambitieuse.</p>
        </div>

        <div class="department-grid">
            <article><i class="fas fa-code"></i><h3>Technique</h3><p>Produit, développement, infrastructure, qualité.</p><strong>5 postes</strong></article>
            <article><i class="fas fa-chart-line"></i><h3>Commercial</h3><p>Vente B2B, partenariats, relation grands comptes.</p><strong>3 postes</strong></article>
            <article><i class="fas fa-bullhorn"></i><h3>Marketing</h3><p>Acquisition, marque, contenu, campagnes.</p><strong>2 postes</strong></article>
            <article><i class="fas fa-gears"></i><h3>Opérations</h3><p>Process, déploiement client, excellence terrain.</p><strong>3 postes</strong></article>
        </div>
    </section>

    <section id="offres" class="section jobs-section">
        <div class="section-heading">
            <span class="eyebrow">Offres</span>
            <h2>Postes prioritaires.</h2>
        </div>

        <div class="job-list">
            <article class="job-card">
                <div>
                    <span>Technique</span>
                    <h3>Développeur Full-Stack Senior</h3>
                    <p>Construire les interfaces et services clés de la plateforme TOOAUTO PRO.</p>
                </div>
                <ul>
                    <li>CDI</li>
                    <li>Abidjan / Hybride</li>
                    <li>5+ ans</li>
                </ul>
                <a href="{{ route('offre.details', 'developpeur-fullstack') }}">Voir l’offre <i class="fas fa-arrow-right"></i></a>
            </article>

            <article class="job-card">
                <div>
                    <span>Technique</span>
                    <h3>DevOps Engineer</h3>
                    <p>Fiabiliser l’infrastructure, les déploiements et la supervision applicative.</p>
                </div>
                <ul>
                    <li>CDI</li>
                    <li>Abidjan</li>
                    <li>3+ ans</li>
                </ul>
                <a href="{{ route('offre.details', 'devops-engineer') }}">Voir l’offre <i class="fas fa-arrow-right"></i></a>
            </article>

            <article class="job-card">
                <div>
                    <span>Commercial</span>
                    <h3>Commercial Senior B2B</h3>
                    <p>Développer le portefeuille entreprises, garages et partenaires automobiles.</p>
                </div>
                <ul>
                    <li>CDI</li>
                    <li>Abidjan</li>
                    <li>5+ ans</li>
                </ul>
                <a href="{{ route('offre.details', 'commercial-senior') }}">Voir l’offre <i class="fas fa-arrow-right"></i></a>
            </article>
        </div>
    </section>

    <section class="section candidate-section">
        <div class="section-heading">
            <span class="eyebrow">Process</span>
            <h2>Un recrutement clair et rapide.</h2>
        </div>
        <div class="process-list">
            <div><span>01</span><strong>Échange initial</strong><p>Comprendre votre parcours, vos attentes et le poste visé.</p></div>
            <div><span>02</span><strong>Entretien métier</strong><p>Approfondir vos compétences avec l’équipe concernée.</p></div>
            <div><span>03</span><strong>Cas pratique</strong><p>Évaluer votre manière de raisonner sur un sujet réel.</p></div>
            <div><span>04</span><strong>Proposition</strong><p>Aligner mission, conditions et intégration.</p></div>
        </div>
    </section>
@endsection
