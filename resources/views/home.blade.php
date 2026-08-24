@extends('layouts.app')

@section('title', 'TOOAUTO PRO - Gestion automobile pour flottes, garages et partenaires')

@section('content')
    <section id="accueil" class="hero-section">
        <div class="hero-media" aria-hidden="true">
            <img src="{{ asset('images/cover_pro.png') }}" alt="">
        </div>
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <div class="hero-copy">
                <span class="eyebrow">TOOAUTO PRO</span>
                <h1>Centralisez véhicules, entretiens et partenaires.</h1>
                <p>Une plateforme de pilotage automobile pour les flottes, garages et réseaux qui veulent garder leurs opérations sous contrôle.</p>
                <div class="hero-actions">
                    <a href="#contact" class="btn btn-primary"><i class="fas fa-calendar-check"></i> Demander une démo</a>
                    <a href="#produit" class="btn btn-secondary">Voir le produit</a>
                </div>
            </div>

            <div class="image-frame hero-image-frame">
                <img src="{{ asset('images/product-dashboard-premium.jpg') }}" alt="Aperçu d'un tableau de bord de gestion de flotte automobile TOOAUTO PRO">
            </div>
        </div>
    </section>

    <section class="proof-strip">
        <div><strong>1 espace</strong><span>pour véhicules, documents, entretiens et partenaires.</span></div>
        <div><strong>24/7</strong><span>accès web et mobile pour vos équipes terrain.</span></div>
        <div><strong>Rôles</strong><span>accès contrôlés selon utilisateur, équipe ou partenaire.</span></div>
        <div><strong>Alertes</strong><span>échéances critiques visibles avant qu’elles ne coûtent cher.</span></div>
    </section>

    <section class="section problem-section">
        <div class="section-heading">
            <span class="eyebrow">Problèmes résolus</span>
            <h2>Moins de fichiers dispersés. Moins d’oublis. Plus de maîtrise.</h2>
        </div>
        <div class="problem-grid">
            <article><i class="fas fa-folder-open"></i><h3>Documents éparpillés</h3><p>Cartes grises, assurances, contrats et historiques sont difficiles à retrouver au bon moment.</p></article>
            <article><i class="fas fa-clock"></i><h3>Échéances oubliées</h3><p>Visites techniques, entretiens et renouvellements créent des risques lorsqu’ils ne sont pas anticipés.</p></article>
            <article><i class="fas fa-comments"></i><h3>Communication fragmentée</h3><p>Garages, conducteurs et gestionnaires échangent sur plusieurs canaux sans trace opérationnelle claire.</p></article>
            <article><i class="fas fa-chart-pie"></i><h3>Coûts peu visibles</h3><p>Les dépenses d’entretien, incidents et immobilisations restent difficiles à piloter sans vue consolidée.</p></article>
        </div>
    </section>

    <section id="produit" class="section product-section">
        <div>
            <span class="eyebrow">Produit</span>
            <h2>Une interface opérationnelle, lisible dès le premier écran.</h2>
            <p>TOOAUTO PRO donne aux équipes une vue immédiate sur les priorités: véhicules actifs, documents manquants, entretiens à venir, partenaires impliqués et coûts à surveiller.</p>
            <div class="product-points">
                <span><i class="fas fa-check"></i> Vue flotte consolidée</span>
                <span><i class="fas fa-check"></i> Alertes documentaires</span>
                <span><i class="fas fa-check"></i> Suivi partenaire</span>
            </div>
        </div>
        <div class="image-frame">
            <img src="{{ asset('images/product-dashboard-premium.jpg') }}" alt="Interface claire de suivi de véhicules, alertes et documents">
        </div>
    </section>

    <section class="section audience-section">
        <div class="section-heading">
            <span class="eyebrow">Pour qui ?</span>
            <h2>Une plateforme pour chaque acteur automobile.</h2>
        </div>
        <div class="audience-grid">
            <article><i class="fas fa-truck-fast"></i><h3>Gestionnaires de flotte</h3><p>Pilotez véhicules, conducteurs, contrats, alertes et coûts dans une seule vue.</p></article>
            <article><i class="fas fa-warehouse"></i><h3>Garages & ateliers</h3><p>Suivez les interventions, les rendez-vous, les devis et la qualité de service.</p></article>
            <article><i class="fas fa-car"></i><h3>Concessionnaires</h3><p>Améliorez le suivi client, les services après-vente et la relation de confiance.</p></article>
            <article><i class="fas fa-shield"></i><h3>Assureurs & services</h3><p>Coordonnez contrats, sinistres, documents et échéances avec les clients.</p></article>
        </div>
    </section>

    <section id="fonctionnalites" class="section section-light">
        <div class="section-heading">
            <span class="eyebrow">Fonctionnalités</span>
            <h2>Tout ce qu’il faut pour piloter sans complexité.</h2>
            <p>Des modules pratiques, pensés pour les opérations quotidiennes plutôt que pour la théorie.</p>
        </div>

        <div class="feature-grid">
            <article class="feature-card"><i class="fas fa-layer-group"></i><h3>Gestion centralisée</h3><p>Fiches véhicules, documents, conducteurs, affectations et historique réunis dans un espace unique.</p></article>
            <article class="feature-card"><i class="fas fa-screwdriver-wrench"></i><h3>Entretien maîtrisé</h3><p>Planifiez les interventions, suivez les échéances et gardez une trace fiable de chaque opération.</p></article>
            <article class="feature-card"><i class="fas fa-bell"></i><h3>Alertes intelligentes</h3><p>Anticipez assurances, visites techniques, contrats, maintenances et actions prioritaires.</p></article>
            <article class="feature-card"><i class="fas fa-handshake"></i><h3>Réseau partenaire</h3><p>Connectez vos clients et vos équipes à des garages, ateliers et prestataires certifiés.</p></article>
            <article class="feature-card"><i class="fas fa-shield-halved"></i><h3>Données sécurisées</h3><p>Accès par rôle, traçabilité et documents centralisés dans un environnement contrôlé.</p></article>
            <article class="feature-card"><i class="fas fa-chart-line"></i><h3>Pilotage clair</h3><p>Suivez les volumes, coûts, incidents et performances pour agir plus tôt.</p></article>
        </div>
    </section>

    <section id="a-propos" class="section split-section">
        <div>
            <span class="eyebrow">Comment ça marche ?</span>
            <h2>Une mise en place structurée, sans friction inutile.</h2>
            <p>Nous partons de votre réalité: nombre de véhicules, équipes, partenaires, documents et échéances. Puis nous configurons un espace simple à utiliser au quotidien.</p>
            <a href="#contact" class="text-link">Parler à un conseiller <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="method-visual-stack">
            <div class="image-frame">
                <img src="{{ asset('images/method-consulting-premium.jpg') }}" alt="Équipe automobile configurant la gestion d'une flotte sur tablette">
            </div>
            <div class="process-list">
                <div><span>01</span><strong>Ajoutez vos véhicules</strong><p>Importez fiches, documents, conducteurs, contrats et partenaires associés.</p></div>
                <div><span>02</span><strong>Configurez vos alertes</strong><p>Définissez les rappels importants: entretien, assurance, visite technique, documents.</p></div>
                <div><span>03</span><strong>Pilotez vos opérations</strong><p>Suivez les priorités, les coûts, les interventions et l’état de chaque véhicule.</p></div>
            </div>
        </div>
    </section>

    <section class="section security-section">
        <div class="section-heading">
            <span class="eyebrow">Sécurité & données</span>
            <h2>Les informations sensibles restent organisées et contrôlées.</h2>
        </div>
        <div class="security-grid">
            <article><i class="fas fa-user-lock"></i><h3>Accès par rôle</h3><p>Attribuez les droits selon les équipes, les métiers et les partenaires.</p></article>
            <article><i class="fas fa-clock-rotate-left"></i><h3>Traçabilité</h3><p>Gardez l’historique des actions, documents et interventions importantes.</p></article>
            <article><i class="fas fa-database"></i><h3>Centralisation</h3><p>Réduisez les pertes d’information et les doublons entre fichiers et messages.</p></article>
        </div>
    </section>

    <section id="partenaires" class="section section-light">
        <div class="section-heading">
            <span class="eyebrow">Partenaires</span>
            <h2>Un réseau automobile mieux coordonné.</h2>
            <p>Chaque intervenant dispose des bonnes informations, au bon moment, sans ouvrir tout votre système.</p>
        </div>
        <div class="partner-grid">
            <div><i class="fas fa-car"></i><strong>Concessionnaires</strong><span>Suivi client, reprise, historique et services associés.</span></div>
            <div><i class="fas fa-warehouse"></i><strong>Garages</strong><span>Interventions, rendez-vous, devis et maintenance.</span></div>
            <div><i class="fas fa-gas-pump"></i><strong>Stations</strong><span>Dépenses, carburant, consommations et contrôle.</span></div>
            <div><i class="fas fa-shield"></i><strong>Assurances</strong><span>Contrats, échéances, sinistres et documents.</span></div>
            <div><i class="fas fa-truck-fast"></i><strong>Gestionnaires</strong><span>Flottes, conducteurs, affectations et alertes.</span></div>
            <div><i class="fas fa-gears"></i><strong>Ateliers</strong><span>Diagnostic, pièces, suivi technique et qualité.</span></div>
        </div>
        <div class="partner-visual">
            <div>
                <span class="eyebrow">Coordination terrain</span>
                <h3>Les échanges avec les prestataires deviennent plus simples à suivre.</h3>
                <p>Chaque intervention peut être reliée à un véhicule, un partenaire, un document et une échéance.</p>
            </div>
            <div class="image-frame">
                <img src="{{ asset('images/partner-garage-premium.jpg') }}" alt="Technicien garage et gestionnaire de flotte collaborant autour d'un véhicule">
            </div>
        </div>
        <div class="partner-cta">
            <strong>Vous êtes un professionnel automobile ?</strong>
            <a href="#contact">Rejoindre le réseau <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>

    <section id="tarifs" class="section section-dark">
        <div class="section-heading">
            <span class="eyebrow">Tarifs</span>
            <h2>Des offres lisibles selon votre niveau d’usage.</h2>
            <p>Les prix sont présentés par espace de gestion. Le tarif final dépend du volume de véhicules, des intégrations et du niveau d’accompagnement.</p>
        </div>

        <div class="pricing-grid">
            <article class="price-card">
                <h3>Découverte</h3>
                <div class="price">0 FCFA</div>
                <p>Pour tester la logique TOOAUTO PRO avec une petite équipe.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Fiches véhicules essentielles</li>
                    <li><i class="fas fa-check"></i> Documents de base</li>
                    <li><i class="fas fa-check"></i> Accès web et mobile</li>
                </ul>
                <a href="#contact" class="btn btn-secondary">Démarrer</a>
            </article>
            <article class="price-card featured">
                <span class="badge">Recommandé</span>
                <h3>Standard</h3>
                <div class="price">7,25 FCFA <small>/ mois</small></div>
                <p>Pour suivre une flotte active avec alertes et historique.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Alertes et échéances</li>
                    <li><i class="fas fa-check"></i> Historique d’entretien</li>
                    <li><i class="fas fa-check"></i> Support prioritaire</li>
                </ul>
                <a href="#contact" class="btn btn-primary">Demander une démo</a>
            </article>
            <article class="price-card">
                <h3>Sur mesure</h3>
                <div class="price">Devis</div>
                <p>Pour les réseaux, flottes importantes et intégrations spécifiques.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Multi-entreprises</li>
                    <li><i class="fas fa-check"></i> API et intégrations</li>
                    <li><i class="fas fa-check"></i> Accompagnement dédié</li>
                </ul>
                <a href="#contact" class="btn btn-secondary">Nous contacter</a>
            </article>
        </div>
    </section>

    <section class="section testimonial-section">
        <div class="section-heading">
            <span class="eyebrow">Crédibilité</span>
            <h2>Une expérience pensée pour les équipes qui travaillent vite.</h2>
        </div>
        <div class="testimonial-grid">
            <article><p>“La priorité n’est plus de chercher l’information, mais d’agir au bon moment.”</p><strong>Responsable flotte</strong><span>Entreprise de services</span></article>
            <article><p>“Le suivi des interventions devient plus clair entre nos équipes et les garages.”</p><strong>Coordinateur opérations</strong><span>Réseau automobile</span></article>
            <article><p>“Les documents sensibles et les échéances sont enfin visibles dans un même espace.”</p><strong>Direction administrative</strong><span>PME multi-sites</span></article>
        </div>
    </section>

    <section id="faq" class="section faq-section">
        <div class="section-heading">
            <span class="eyebrow">FAQ</span>
            <h2>Les questions fréquentes.</h2>
        </div>
        <div class="faq-list">
            <details open><summary>TOOAUTO PRO est-il adapté aux flottes professionnelles ?</summary><p>Oui. La plateforme suit plusieurs véhicules, utilisateurs, documents et échéances répétées.</p></details>
            <details><summary>Quelles informations peut-on suivre pour chaque véhicule ?</summary><p>Documents administratifs, entretien, contrats, alertes, affectations, coûts et historique des actions.</p></details>
            <details><summary>Comment fonctionne la mise en place ?</summary><p>Nous cadrons votre organisation, centralisons vos données puis configurons les alertes et accès adaptés.</p></details>
            <details><summary>Peut-on connecter des partenaires externes ?</summary><p>Oui. Garages, ateliers, assureurs et autres prestataires peuvent intervenir selon les droits attribués.</p></details>
            <details><summary>Les partenaires ont-ils accès à toutes les données ?</summary><p>Non. Les accès sont limités selon les rôles, les responsabilités et les informations nécessaires.</p></details>
            <details><summary>Les tarifs sont-ils par véhicule ou par utilisateur ?</summary><p>La tarification peut dépendre du volume de véhicules, du nombre d’utilisateurs et des modules activés.</p></details>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div>
            <span class="eyebrow">Contact</span>
            <h2>Voyons comment TOOAUTO PRO peut s’adapter à votre organisation.</h2>
            <p>Partagez votre contexte: nombre de véhicules, équipes, partenaires et priorités. Nous vous proposerons une configuration claire.</p>
            <div class="contact-items">
                <a href="mailto:contact@tooauto-pro.com"><i class="fas fa-envelope"></i> contact@tooauto-pro.com</a>
                <a href="tel:+33123456789"><i class="fas fa-phone"></i> +33 1 23 45 67 89</a>
            </div>
        </div>
        <form class="contact-form">
            <div class="form-row">
                <label>Prénom<input type="text" name="prenom" required></label>
                <label>Nom<input type="text" name="nom" required></label>
            </div>
            <label>Email<input type="email" name="email" required></label>
            <label>Sujet<select name="sujet"><option>Demande de démo</option><option>Devenir partenaire</option><option>Tarifs</option><option>Support</option></select></label>
            <label>Message<textarea name="message" rows="4" placeholder="Votre besoin, votre flotte, votre organisation..."></textarea></label>
            <button type="submit" class="btn btn-primary">Envoyer la demande</button>
        </form>
    </section>
@endsection
