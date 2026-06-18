# 🎓 ISI SUPTECH - Thème WordPress

![WordPress](https://img.shields.io/badge/WordPress-Theme-21759B?logo=wordpress&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-CDN-06B6D4?logo=tailwindcss&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

Thème WordPress personnalisé pour **ISI SUPTECH** — Institut Supérieur d'Informatique et de Technologie, Abidjan, Côte d'Ivoire.

Un site vitrine institutionnel moderne, responsive et performant, conçu pour présenter les formations, le processus d'admission et la vie étudiante de l'établissement.

---

## 📸 Aperçu

| Accueil | Formations | Admissions |
|---------|-----------|------------|
| Hero animé avec stats | Catalogue filtrable + cartes | Processus en 5 étapes + formulaire |

| Vie Étudiante | À Propos | Contact |
|---------------|----------|---------|
| Campus, clubs & événements | Histoire, valeurs & équipe | Formulaire + carte + FAQ |

---

## ✨ Fonctionnalités

### 🎨 Design & UI
- **Design premium** fidèle aux maquettes HTML/Tailwind
- **Responsive** — menu hamburger mobile avec drawer animé
- **Micro-animations** — fade-in-up, card-lift, image zoom, hover effects
- **Glassmorphism** — header sticky avec backdrop blur
- **Typographie moderne** — Public Sans (titres) + Inter (corps)
- **Palette cohérente** — Bleu institutionnel `#1f4085` + Or `#ffba2d`

### 🏗️ Architecture WordPress
- **Header/Footer partagés** (`header.php` / `footer.php`) sur toutes les pages
- **Templates de page** dédiés pour chaque section du site
- **Navigation dynamique** — lien actif détecté automatiquement via `is_page()`
- **Hooks WordPress** — `wp_head()`, `wp_footer()`, `body_class()` intégrés
- **Permaliens propres** — `/formations/`, `/admissions/`, etc.

### 📱 Menu Mobile
- Bouton hamburger avec animation → croix (X)
- Drawer latéral (320px) glissant depuis la droite
- Overlay sombre semi-transparent
- Liens avec icônes Material Symbols
- Boutons CTA "Espace Étudiant" + "S'inscrire"
- Scroll bloqué à l'ouverture

---

## 📁 Structure des fichiers

```
hello-elementor-isi/
├── header.php                  # En-tête global (Tailwind config, styles, nav, menu mobile)
├── footer.php                  # Pied de page global (liens, contact, copyright)
├── front-page.php              # Page d'accueil
├── page-formations.php         # Catalogue des formations (Licences, BTS, Masters)
├── page-admissions.php         # Processus d'admission + formulaire de candidature
├── page-vie-etudiante.php      # Campus, infrastructures, associations, événements
├── page-a-propos.php           # Mission, valeurs, timeline historique, équipe
├── page-contact.php            # Formulaire de contact + FAQ + carte
├── page-actualites.php         # Blog / actualités avec sidebar
├── page-formation-detail.php   # Page détail d'une formation
├── functions.php               # Fonctions du thème WordPress
├── style.css                   # Métadonnées du thème (obligatoire WordPress)
├── js/
│   └── isi-main.js             # Scripts JavaScript du thème
└── .gitignore
```

---

## 🚀 Installation

### Prérequis
- **XAMPP** (ou tout serveur Apache/PHP/MySQL)
- **WordPress 6.x**
- **PHP 7.4+**

### Étapes

1. **Cloner le repo** dans le dossier des thèmes WordPress :
   ```bash
   cd /chemin/vers/wordpress/wp-content/themes/
   git clone https://github.com/A2k-dieylany/isi-suptech.git hello-elementor-isi
   ```

2. **Activer le thème** dans WordPress :
   - Aller dans `Apparence > Thèmes`
   - Activer **Hello Elementor ISI**

3. **Créer les pages** dans WordPress (`Pages > Ajouter`) :

   | Page | Slug | Template à sélectionner |
   |------|------|------------------------|
   | Accueil | `/` | Page d'Accueil ISI SUPTECH |
   | Formations | `formations` | Page Formations ISI SUPTECH |
   | Admissions | `admissions` | Page Admissions ISI SUPTECH |
   | Vie Étudiante | `vie-etudiante` | Page Vie Étudiante ISI SUPTECH |
   | À Propos | `a-propos` | Page A Propos ISI SUPTECH |
   | Contact | `contact` | Page Contact ISI SUPTECH |
   | Actualités | `actualites` | Page Actualites ISI SUPTECH |

4. **Configurer la page d'accueil** :
   - `Réglages > Lecture > Page d'accueil statique` → Sélectionner "Accueil"

5. **Configurer les permaliens** :
   - `Réglages > Permaliens` → Choisir "Nom de l'article"
   - Sauvegarder pour régénérer le `.htaccess`

---

## 🛠️ Technologies

| Technologie | Usage |
|-------------|-------|
| **WordPress** | CMS / Backend |
| **PHP** | Templates & logique serveur |
| **TailwindCSS (CDN)** | Framework CSS utilitaire |
| **Google Fonts** | Public Sans + Inter |
| **Material Symbols** | Icônes (Google) |
| **Vanilla JS** | Menu mobile, interactions |

---

## 📄 Pages du site

| # | Page | Sections principales |
|---|------|---------------------|
| 1 | **Accueil** | Hero animé, programmes phares, statistiques, témoignages, partenaires, CTA |
| 2 | **Formations** | Filtres, cartes Licences/BTS, cartes Masters (RESI featured), CTA admissions |
| 3 | **Admissions** | Hero + dates, processus 5 étapes, formulaire candidature, tarifs scolarité |
| 4 | **Vie Étudiante** | Stats campus, galerie photos, infrastructures, associations/clubs, événements, témoignages |
| 5 | **À Propos** | Mission, valeurs (4 piliers), timeline historique, équipe dirigeante, partenaires |
| 6 | **Contact** | Hero, cartes contact, formulaire, carte simulée, contacts par service, réseaux sociaux, FAQ |
| 7 | **Actualités** | Article à la une, grille articles, sidebar (recherche, catégories, articles récents, newsletter) |
| 8 | **Détail Formation** | Fiche détaillée d'un programme |

---

## 👤 Auteur

**Dieylany Khouma**
- GitHub : [@A2k-dieylany](https://github.com/A2k-dieylany)

---

## 📝 License

Ce projet est sous licence **MIT**. Voir le fichier [LICENSE](LICENSE) pour plus de détails.
