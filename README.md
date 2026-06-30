# TOOAUTO PRO - Site Vitrine

Un site vitrine moderne et interactif pour TOOAUTO PRO, application mobile dédiée au secteur de l'automobile.

## 🚗 À propos

TOOAUTO PRO est une application mobile et un service numérique qui centralise la gestion automobile, permet le suivi de l'entretien et connecte particuliers et professionnels du secteur.

## ✨ Fonctionnalités du site

- **Design moderne et responsive** : Interface adaptée à tous les appareils
- **Navigation fluide** : Menu fixe avec défilement fluide
- **Sections complètes** :
  - Accueil avec hero section animée
  - Fonctionnalités principales
  - **Blog & Actualités** : Articles, conseils d'experts et newsletter
  - Valeurs ajoutées
  - Partenaires
  - Témoignages clients
  - Téléchargement (iOS/Android)
  - FAQ
  - Formulaire de contact
- **Animations interactives** : Effets de survol, animations au scroll
- **Performance optimisée** : Chargement rapide et expérience utilisateur fluide

## 🛠️ Technologies utilisées

- **Backend** : Laravel 11
- **Frontend** : HTML5, CSS3, JavaScript ES6+
- **CSS Framework** : Tailwind CSS 4.0
- **Build Tool** : Vite
- **Icons** : Font Awesome 6
- **Fonts** : Inter (Google Fonts)

## 🚀 Installation et démarrage

### Prérequis
- PHP 8.2+
- Composer
- Node.js 18+
- npm ou yarn

### Installation

1. **Cloner le projet**
   ```bash
   git clone [url-du-repo]
   cd landing-page-tooauto-pro
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Installer les dépendances Node.js**
   ```bash
   npm install
   ```

4. **Configuration de l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Compiler les assets**
   ```bash
   npm run build
   ```

6. **Démarrer le serveur de développement**
   ```bash
   php artisan serve
   ```

   Ou pour le développement avec rechargement automatique :
   ```bash
   npm run dev
   ```

## 📱 Structure du site

### Sections principales

1. **Accueil** (`#accueil`)
   - Présentation de TOOAUTO PRO
   - Call-to-action principal
   - Design hero avec animations

2. **Fonctionnalités** (`#fonctionnalites`)
   - Gestion centralisée des véhicules
   - Suivi entretien
   - Connexion avec professionnels
   - Interface intuitive
   - Offres exclusives
   - Sécurité garantie

3. **Blog & Actualités** (`#blog`)
   - Articles sur l'automobile
   - Conseils d'experts
   - Actualités du secteur
   - Newsletter d'abonnement
   - Catégories : Entretien, Écologie, Technologie

4. **Valeurs ajoutées**
   - Simplicité d'utilisation
   - Intégrité des données
   - Déploiement web
   - Accompagnement client
   - Évolutivité permanente

5. **Partenaires** (`#partenaires`)
   - Réseau de professionnels certifiés
   - Opportunités de partenariat

6. **Témoignages** (`#temoignages`)
   - Avis clients authentiques
   - Système de notation

7. **Téléchargement** (`#telechargement`)
   - Liens App Store et Google Play
   - Fonctionnalités premium

8. **FAQ**
   - Questions fréquentes
   - Réponses claires

9. **Contact** (`#contact`)
   - Formulaire de contact
   - Informations de contact
   - Réseaux sociaux

## 🎨 Personnalisation

### Couleurs
Le site utilise une palette de couleurs moderne :
- **Primaire** : Bleu (#3B82F6)
- **Secondaire** : Gris (#64748B)
- **Accent** : Violet (#D946EF)
- **Gradients** : Dégradés bleu-violet

### Typographie
- **Police principale** : Inter (Google Fonts)
- **Hiérarchie claire** : Titres, sous-titres, corps de texte

### Animations
- **Effets de survol** : Cartes, boutons
- **Animations au scroll** : Apparition progressive des éléments
- **Transitions fluides** : 300ms pour une expérience agréable

## 📱 Responsive Design

Le site est entièrement responsive avec :
- **Mobile First** : Conception mobile en priorité
- **Breakpoints** : sm (640px), md (768px), lg (1024px), xl (1280px)
- **Navigation mobile** : Menu hamburger avec animations
- **Grilles adaptatives** : Layouts qui s'adaptent à la taille d'écran

## 🔧 Développement

### Structure des fichiers
```
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php      # Layout principal
│   └── home.blade.php         # Page d'accueil
├── css/
│   └── app.css               # Styles personnalisés
└── js/
    └── app.js                # JavaScript principal
```

### Commandes utiles
```bash
# Développement avec rechargement automatique
npm run dev

# Build de production
npm run build

# Vérification des assets
php artisan view:clear
```

## 🚀 Déploiement

### Production
1. Compiler les assets : `npm run build`
2. Optimiser l'autoloader : `composer install --optimize-autoloader --no-dev`
3. Mettre en cache les configurations : `php artisan config:cache`
4. Mettre en cache les routes : `php artisan route:cache`
5. Mettre en cache les vues : `php artisan view:cache`

### Environnements
- **Développement** : `.env` avec `APP_ENV=local`
- **Production** : `.env` avec `APP_ENV=production`

## 📊 Performance

### Optimisations
- **Images optimisées** : Formats WebP, compression automatique
- **CSS/JS minifiés** : Réduction de la taille des fichiers
- **Lazy loading** : Chargement différé des images
- **Cache navigateur** : Headers de cache appropriés

### Métriques cibles
- **First Contentful Paint** : < 1.5s
- **Largest Contentful Paint** : < 2.5s
- **Cumulative Layout Shift** : < 0.1

## 🤝 Contribution

1. Fork le projet
2. Créer une branche feature (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 📞 Support

Pour toute question ou support :
- **Email** : contact@tooauto-pro.com
- **Téléphone** : +33 1 23 45 67 89
- **Adresse** : 123 Rue de l'Innovation, 75001 Paris, France

---

**TOOAUTO PRO** - Votre partenaire de confiance pour la gestion automobile intelligente 🚗✨
