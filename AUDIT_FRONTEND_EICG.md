# 📋 AUDIT FRONT-END – PROJET EICG

> **Date :** 2026-06-30  
> **Analysé par :** Kilo (expert dev)  
> **Projet :** Site web officiel du Groupe EICG (École Internationale de Commerce et de Gestion)  
> **Stack détectée :** PHP MVC maison + Phroute + Bootstrap 5 + jQuery + Swiper.js + DOMpdf + PHPMailer

---

## 1. 🏗️ ARCHITECTURE GÉNÉRALE

```
eicg/
├── index.php                  # Point d'entrée (router)
├── app/
│   ├── configs/               # const.php, helpers.php, actions.php
│   ├── controllers/           # Controller.php, ControllerException.php, etc.
│   ├── core/                  # Router, Auth, Database, MainController, Model
│   ├── models/                # Factory.php + copies
│   ├── services/              # Service.php + copie
│   ├── classes/               # PdfGenerator, Mailer
│   └── middlewares/           # RouteMiddleWare, AuthMiddleWare
├── views/
│   ├── layout.php             # Layout principal (Bootstrap)
│   ├── error.php              # Layout erreur (⚠️ liens cassés vers src/includes/)
│   ├── home.php               # Page d'accueil (673 lignes)
│   ├── about.php              # Page À propos (293 lignes)
│   ├── contact.php            # Page Contact (148 lignes)
│   ├── inscription.php        # Page Inscription (354 lignes)
│   ├── welcome.php            # ⚠️ Page vide (1 seule ligne)
│   ├── includes/
│   │   ├── navbar.php         # Barre de navigation
│   │   ├── footer.php         # Pied de page + formulaire contact/inscription
│   │   ├── style.php          # Meta + favicon (⚠️ liens cassés)
│   │   └── script.php         # Scripts (⚠️ liens cassés)
│   └── errors/404.php
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── style.css      # 1691 lignes
│   │   │   └── anime.css      # 2933 lignes (⚠️ duplication)
│   │   ├── js/
│   │   │   └── main.js        # 223 lignes (jQuery)
│   │   └── images/            # Images présentes
│   └── pdfs/                  # Bulletins générés
└── db.sql
```

---

## 2. ✅ CE QUI EST BIEN (Points positifs)

### 2.1 Stack technique solide
- **Bootstrap 5.3.3** : Framework CSS mature, responsive, bien maîtrisé.
- **Swiper.js** : Librairie moderne pour le carrousel des actualités.
- **jQuery 3.7.1** : Bien versionné, utilisation cohérente.
- **DOMpdf + PHPMailer** : Excellents choix pour PDF et emails.
- **Phroute** : Routeur léger et performant.

### 2.2 Design & Responsive
- Grille **Bootstrap** bien utilisée (`col-lg-*`, `col-md-*`, `col-sm-*`).
- Breakpoints cohérents (mobile/tablette/desktop).
- Images responsives avec `img-fluid`.
- Menu burger fonctionnel sur mobile.
- Classes utilitaires bien pensées (`d-none d-lg-flex`, `d-lg-none`).

### 2.3 Accessibilité (a11y)
- Skip link « Aller au contenu principal ».
- `aria-label`, `aria-labelledby`, `aria-expanded`, `aria-controls`.
- Texte alternatif (`alt`) sur toutes les images.
- États de focus gérés.
- Labels associés aux inputs.

### 2.4 SEO de base
- Meta description et keywords présents.
- Balises `<title>` dynamiques via `$data['title']`.
- Structure sémantique (`header`, `main` implicite, `section`, `footer`).

### 2.5 Expérience utilisateur
- Bouton « Retour en haut » fonctionnel.
- Header sticky avec changement d’état au scroll.
- Animations de compteurs (statistiques).
- Feedback visuel sur les formulaires (loading spinner, alertes succès/erreur).
- Navigation active au scroll (ScrollSpy basique en jQuery).

### 2.6 Gestion de formulaire
- Validation HTML5 Bootstrap (`required`, `type="email"`, `type="tel"`).
- Validation jQuery centralisée (`EICGFormValidation`).
- États de chargement sur les boutons submit.
- Case à cocher RGPD obligatoire.

### 2.7 Identité visuelle
- Palette de couleurs cohérente (bleu `#18385f` + rouge `#c00000`).
- Police Google Fonts (Poppins) bien choisie pour un site éducatif.
- Variables CSS bien organisées (`:root`).
- Icônes Bootstrap Icons partout (cohérence).

---

## 3. ❌ PROBLÈMES ET FAilles (À corriger)

### 3.1 Architecture CSS – Doublement critique

| Fichier | Lignes | Problème |
|---|---|---|
| `style.css` | 1691 | Déclare toutes les variables CSS |
| `anime.css` | 2933 | **Déclare les mêmes variables AGAIN** |

Les deux fichiers redéfinissent les mêmes tokens (`:root { --color-primary ... }`). C'est une **maintenance impossible** : si on change une couleur, il faut la changer en 2 endroits. Solution : extraire les variables dans un fichier `_variables.css`.

### 3.2 Assets cassés ou manquants

**`views/includes/style.php` :**
```php
<link rel="icon" href="<?= ASSETS ?>img/icon.ico" type="image/x-icon" />
```
→ Le dossier `img/` n'existe pas dans `public/assets/`. Le favicon `logo-eicg.jpg` existe mais pas de `.ico`.

**`views/includes/script.php` :**
```php
<script src="<?= ASSETS ?>js/core/jquery.3.2.1.min.js"></script>
<script src="<?= ASSETS ?>js/core/popper.min.js"></script>
<script src="<?= ASSETS ?>js/core/bootstrap.min.js"></script>
```
→ Ces fichiers n'existent pas (le projet utilise les CDN dans `layout.php`). Ce `script.php` est inclus nulle part correctement.

**Image manquante :**
- `views/inscription.php` référence `<?= ASSETS ?>images/inscription.jpg` → **Image inexistante**.

### 3.3 Liens et navigation cassés

**Navbar (`views/includes/navbar.php`) :**
```php
<a class="nav-link" href="<?= HOME ?>cabinet">Cabinet</a>
```
→ Il n'existe **aucune vue `cabinet.php`** dans `views/`. Le lien est mort.

```php
<li><a class="dropdown-item" href="#galerie-photo">GALERIE PHOTOS</a></li>
<li><a class="dropdown-item" href="#galerie-video">GALERIE VIDÉOS</a></li>
```
→ Les ancres `#galerie-photo` et `#galerie-video` n'existent sur aucune page.

```php
<a class="nav-link" href="#stage-emploi">Stage/Emploi</a>
```
→ La section `#stage-emploi` n'existe sur aucune page vue.

**Page About (`views/about.php`) :**
```php
<a href="inscription.php" class="btn btn-outline-custom btn-lg">
```
→ Lien **relatif codé en dur** au lieu d'utiliser `<?= LINK ?>inscription` ou `<?= HOME ?>inscription`. Incohérence totale avec le reste du site.

### 3.4 Footer – Confusion UX

Le `footer.php` contient :
1. Un **formulaire d'inscription complet** (nom, email, téléphone, cursus, consentement RGPD).
2. Un bandeau « Suivez-nous ».
3. Des liens de navigation.

**Problèmes :**
- Le footer fait office de **page de contact ET d'inscription**, ce qui est déroutant.
- La page `contact.php` a aussi un formulaire qui demande le « Cursus souhaité » → ce n'est pas une demande de contact, c'est une pré-inscription déguisée.
- Il y a donc **3 points d'entrée pour s'inscrire** : page `inscription.php`, footer, et page `contact.php`.

### 3.5 Layout d'erreur – Chemins fantômes

`views/error.php` référence :
```php
<?php include 'src/includes/style.php' ?>
<?php include_once 'src/includes/sidebar.php' ?>
<?php include_once 'src/includes/navbar.php' ?>
<?php include_once 'src/includes/footer.php' ?>
<?php include 'src/includes/script.php' ?>
```
→ Le dossier `src/includes/` n'existe pas. Les vrais includes sont dans `views/includes/`. La page 404 et le layout d'erreur sont **totalement cassés**.

### 3.6 Contenu dupliqué

- La section « À propos » existe sur `home.php` (`#about`) **ET** sur `about.php`. Le contenu est similaire mais pas identique → risque d'incohérence.
- La page `about.php` a une section « Cabinet » (`#cabinet`) mais la navbar référence `eicg/cabinet` qui mène à une 404.

### 3.7 Contenu placeholder / données fictives

- Téléphone : `+225 070 000 0000` (non fonctionnel).
- Email : `contact@eicg-edu.com` (domaine non vérifié).
- Étudiants « Jean Dupont » avec matricule fictif dans la réinscription.
- Carte Google Maps avec coordonnées génériques sur Bouaké.
- « Fièrement propulsé par WordPress | Edubin Educational Institute » dans le footer → le site n'est **pas WordPress**.
- Dates d'actualités figées (2022-2023) pour une année académique 2025-2026.

### 3.8 Code PHP – Qualité variable

**Bon :**
- PSR-4 respecté pour les namespaces (`App\Controllers`, `App\Core`).
- Singleton pour la connexion DB.
- `extract($data)` pour injecter les variables dans les vues.
- Gestion de session avec clé nommée (`APP178674846_SESSION`).

**Mauvais :**
- `die("Erreur de connexion...")` dans `Database.php` → pas de gestion d'erreur élégante.
- Beaucoup de code commenté (index.php, helpers.php, etc.).
- Typo « SEXION » au lieu de « SECTION » dans tous les commentaires de `index.php`.
- `Auth.php` référence `"/hotel/"` dans `saveCurrentUrl()` → reste d'un ancien projet hôtelier.
- `helpers.php` est vide (5 lignes, dont 3 vides).
- Constantes `THREE_PIP` et `TWO_PIP` valent toutes les deux `'/../../'` (inutile).
- Fichiers « copy » en vrac : `ControllerUser copy.php`, `ControllerHotel copy.php`, `Service copy.php`, `Factory copy.php`, etc.

### 3.9 Sécurité

- Aucune protection CSRF visible sur les formulaires.
- Les formulaires sont simulés en front-end uniquement (`setTimeout` + succès factice).
- `htmlspecialchars` ou `escape` non utilisés systématiquement pour l'affichage de données utilisateur.
- Aucune configuration `.htaccess` de protection visible (hormis un fichier `.htaccess` vide ou basique).

### 3.10 Performance

- Aucune minification CSS/JS pour la production.
- jQuery 3.7.1 chargé via CDN (bien) + Bootstrap bundle (bien), mais `script.php` essaie en plus de charger des versions locales qui n'existent pas.
- Aucune stratégie de cache visible (pas de `Cache-Control`, pas de versioning d'assets).
- GIF animé (`data-analyst.gif`) lourd dans les formations.

---

## 4. 📄 ANALYSE PAGE PAR PAGE

### 🏠 home.php (673 lignes)

| Élément | État |
|---|---|
| Hero section | ✅ Excellent, CTA clairs |
| Valeurs cardinales | ✅ Bien structuré |
| Section À propos | ⚠️ Dupliqué avec `about.php` |
| Formations (BTS, Licence, Master, Data Analyst, AMA) | ✅ Très complet |
| Cabinet EICG | ✅ Présent (domaines d'intervention) |
| Événement marquant | ✅ Bon usage d'image + overlay |
| Actualités (Swiper) | ✅ Carrousel fonctionnel |
| Section « Stage/Emploi » | ❌ Manquante |

**Verdict :** La page est très complète, mais elle sert de « fourre-tout ». Elle devrait être allégée en déplaçant le contenu « À propos » uniquement sur `about.php`.

---

### ℹ️ about.php (293 lignes)

| Élément | État |
|---|---|
| Hero À propos | ✅ Bon |
| Statistiques (animées) | ✅ Excellent (compteurs) |
| Identité & Vision & Mission | ✅ Clair |
| Valeurs Cardinales | ⚠️ Dupliqué avec `home.php` |
| Pourquoi nous choisir | ✅ Bien |

**Verdict :** Bon contenu, mais redondant avec l'accueil. Les liens « Nos Formations » renvoient vers `#formations` (ancre sur home), ce qui est correct. Le lien « Cabinet » dans la navbar pointe vers une URL qui n'existe pas.

---

### 📞 contact.php (148 lignes)

| Élément | État |
|---|---|
| Hero Contact | ✅ Bon |
| Coordonnées (4 cartes) | ✅ Adresse, Tél, Email, Horaires |
| Carte Google Maps | ✅ Presente (coordonnées génériques Bouaké) |

**Verdict :** Manque un vrai formulaire de contact (demande d'information). Le footer fait double emploi. La carte est fonctionnelle mais les coordonnées sont placeholders.

---

### 📝 inscription.php (354 lignes)

| Élément | État |
|---|---|
| Hero Inscription | ✅ Bon |
| Onglets Nouvelle / Réinscription | ✅ Très bonne UX |
| Formulaire nouvelle inscription | ✅ Complet (nom, prénom, email, téléphone, date naissance, lieu, formation, message, RGPD) |
| Recherche matricule (réinscription) | ⚠️ Simulation front-end uniquement |
| Conditions d'admission | ✅ Présentes (documents requis) |

**Verdict :** La meilleure page du site. Bien structurée, RGPD respecté, onglets utiles. Le formulaire de réinscription est une simulation (pas de backend). L'image hero `inscription.jpg` n'existe pas.

---

### ⚠️ welcome.php (1 ligne)

Contenu : `<h1>Welcome to EICG</h1>`  
→ Page vide, probablement un reliquat de test. À supprimer.

---

## 5. 📊 PLACEMENT DES INFORMATIONS

| Information | Emplacement actuel | Emplacement idéal |
|---|---|---|
| **Nom de l'école + slogan** | Navbar, Footer (✅) | Navbar + Footer |
| **Adresse / Téléphone / Email** | Navbar topbar, Footer, Contact (✅) | Concentrer dans le footer + page Contact |
| **Horaires** | Contact + Footer (✅) | Footer uniquement ou page Contact |
| **Formations** | Home (cartes) + Navbar dropdown (✅) | Home + Navbar + page dédiée |
| **Conditions d'admission** | Inscription uniquement (⚠️) | Page dédiée ou section About |
| **Valeurs cardinales** | Home + About (⚠️ doublon) | About uniquement |
| **Actualités / Événements** | Home uniquement (✅) | Home + page dédiée |
| **Formulaire d'inscription** | Inscription + Footer + Contact (❌ triple) | Page `inscription.php` uniquement |
| **RGPD / consentement** | Inscription + Contact + Footer (✅) | Uniformiser le texte |
| **Réseaux sociaux** | Navbar + Footer (✅) | Footer uniquement suffit |
| **Stage/Emploi** | Navbar (❌ lien mort) | Créer la section |

### ✅ Ce qui EST à sa place
- La navigation principale (Accueil, Présentation, Formations, Contact, Inscription).
- Les coordonnées dans le footer.
- Le formulaire d'inscription sur la page `inscription.php`.
- Les actualités sur la page d'accueil.

### ❌ Ce qui N'EST PAS à sa place
- Le formulaire d'inscription dans le `footer.php` → il étouffe le footer et crée de la confusion.
- Les valeurs cardinales dupliquées sur home ET about.
- Le lien « Cabinet » dans la navbar mène à nulle part.
- Les ancres `#galerie-photo` et `#galerie-video` n'ont pas de cible.

---

## 6. 🛠️ RECOMMANDATIONS PRIORITAIRES

### 🔴 Haute priorité

1. **Corriger le layout d'erreur** (`views/error.php`)
   - Remplacer `src/includes/` par `views/includes/`.
   - Sans quoi la page 404 est illisible.

2. **Supprimer le formulaire du footer** (`views/includes/footer.php`)
   - Déplacer le CTA vers un bouton qui scroll vers `#contact` ou `#inscription`.

3. **Corriger les liens morts de la navbar**
   - Supprimer `#galerie-photo`, `#galerie-video`, `#stage-emploi` jusqu'à ce que les sections existent.
   - Corriger ou supprimer le lien `<?= HOME ?>cabinet`.

4. **Unifier les CSS**
   - Extraire les variables dans un fichier commun.
   - Supprimer la duplication entre `style.css` et `anime.css`.

5. **Réparer les assets**
   - Corriger `style.php` (favicon) et supprimer `script.php` (chemins fantômes).
   - Ajouter l'image `inscription.jpg` ou changer le chemin.

### 🟡 Moyenne priorité

6. **Éviter la duplication de contenu**
   - Choisir : soit le « À propos » est sur la home, soit sur `about.php`, pas les deux.

7. **Rendre les formulaires fonctionnels**
   - Connecter les formulaires (inscription, contact, réinscription) à un vrai backend.
   - Ajouter un token CSRF.

8. **Nettoyer le code mort**
   - Supprimer `welcome.php`.
   - Supprimer les fichiers `* copy.php`.
   - Supprimer le code commenté dans `index.php`, `helpers.php`.

9. **Améliorer la page Contact**
   - Séparer le formulaire de contact (demande d'information) du formulaire d'inscription.

10. **Données réelles**
    - Remplacer les placeholders (téléphone, email, dates).

### 🟢 Basse priorité

11. **Performance**
    - Minifier CSS/JS en production.
    - Versionner les assets (`style.css?v=1.2.0`).

12. **Accessibilité**
    - Améliorer le contraste si nécessaire.
    - Ajouter des sauts de ligne pour lecteurs d'écran (`sr-only`).

13. **SEO**
    - Ajouter des balises Open Graph (Facebook) et Twitter Cards.
    - Générer un sitemap XML.
    - Ajouter un fichier `robots.txt`.

---

## 7. 📝 CONCLUSION GLOBALE

Le site EICG présente une **base front-end solide** techniquement : Bootstrap 5 est bien maîtrisé, le design est cohérent, les composants UI sont modernes (Swiper, modales Bootstrap, animations CSS), et l'approche MVC est respectée.

Cependant, le projet souffre de **problèmes d'assemblage et de coordination** :
- Des chemins d'assets cassés (`style.php`, `script.php`).
- Un layout d'erreur qui référence des dossiers inexistants.
- Une duplication CSS massive (`style.css` + `anime.css`).
- Des liens morts dans la navigation.
- Un footer qui fait office de page de contact ET d'inscription.
- Du contenu dupliqué entre la home et la page About.

En tant que site scolaire, il manque également :
- Des **pages dédiées** (Cabinet, Galerie Photos, Galerie Vidéos, Stage/Emploi).
- Des **données réelles** (coordonnées, dates, images).
- Un **traitement backend** des formulaires (ils sont simulés).

**Score global : 6.5/10**  
- Design & UX : 8/10  
- Technique & Architecture : 5/10  
- Contenu & Cohérence : 5/10  
- Accessibilité & SEO : 6/10

---

*Document généré le 2026-06-30*
