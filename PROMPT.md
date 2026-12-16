# Prompt Directeur — Site Web de l'Institut Technique Industriel de Goma (ITIG Don Bosco)

## 0. Règle absolue : zéro donnée inventée
- Aucune statistique fictive, aucun chiffre inventé, aucun faux témoignage, aucun texte de remplissage (`Lorem ipsum` ou données génériques générées pour meubler).
- Toute donnée affichée sur le site doit provenir soit des faits vérifiés fournis dans le dossier de l'ITIG, soit d'une saisie réelle effectuée dans le back-office par l'équipe autorisée de l'école.
- **Affichage conditionnel strict** : si une information, un chiffre, une photo, un article ou une filière n'est pas encore renseigné ou activé dans le back-office, le bloc correspondant reste proprement masqué (jamais rempli par des données factices).
- **Filières** : Mécanique générale, Mécanique automobile, Électricité, Électronique — et préparation de l'architecture/données pour l'ajout prochain de la filière **Construction** (activable/structurable sans casser la sobriété du site).

## 1. Philosophie visuelle & directives (Skills)
Ce projet applique rigoureusement les principes de :
- **Minimalisme épuré & sobre** : pas d'élément qui gêne, pas de carrousels envahissants, pas de pop-ups, pas d'icônes décoratives superflues, pas d'ombres lourdes ni de dégradés chargés. Uniquement des éléments impactants avec simplicité, de l'espace blanc généreux, des filets fins (`1px` en `#e3e8f0`) et un contraste net.
- **`high-end-visual-design`** : hiérarchie typographique tranchée, rythme vertical maîtrisé, alignement rigoureux, mise en valeur de la photographie authentique et de la matière/précision technique.
- **`apple-design`** : clarté immédiate, surfaces calmes, respect des proportions, lisibilité tactile et visuelle, retenue esthétique, transitions discrètes et intentionnelles.
- **`build-awwward-quality-sites`** : direction éditoriale singulière (« La Forge & L'Empreinte » / fil continu de précision), fluidité d'exécution, soin du détail sur chaque interaction clé (comme l'index monumental des filières), performance élevée.
- **`emil-design-eng`** : ingénierie d'interface soignée — animations physiques subtiles et naturelles (courbes douces, durées courtes, jamais bloquantes, respect de `prefers-reduced-motion`), zéro layout shift, états de focus et d'interaction précis.
- **`seo`** : balisage sémantique HTML5 (`<header>`, `<main>`, `<nav>`, `<section>`, `<article>`, `<footer>`), hiérarchie `<h1>`–`<h3>` logique (un seul `<h1>` par page), métadonnées dynamiques (`<title>`, `<meta name="description">`, OpenGraph) pilotables par page/ressource depuis le back-office, URLs propres, `sitemap.xml` et `robots.txt` générés dynamiquement.

## 2. Charte graphique & stack technique
- **Polices** : `Montserrat` (titres, repères forts, devise, index des filières) + `Geist` (corps de texte, descriptions, formulaires, navigation sobre).
- **Couleurs** :
  - Primaire : `#134e6f`
  - Secondaire : `#2e7d32`
  - Fond principal : `#f8fafc`
  - Bordure fine : `#e3e8f0`
  - Textes sombres neutres : `#111827` / `#1e293b`, surfaces cartes sobres : `#ffffff` (uniquement là où nécessaire pour le contraste ou le formulaire).
- **Stack technique** :
  - Backend : **Laravel** (PHP récent, architecture MVC/Services propre, validation stricte, policies/middlewares).
  - Base de données : **MySQL** (migrations, clés étrangères, index, états `is_published` / `is_active` / `is_upcoming`).
  - Frontend : **Blade** + **Tailwind CSS** (avec tokens `Montserrat`, `Geist`, `#134e6f`, `#2e7d32`, `#f8fafc`, `#e3e8f0` et micro-interactions légères).
  - Back-office : accessible exclusivement via un **slug secret** configuré côté serveur (`config('app.admin_slug')` / `.env`), sans lien public visible vers l'administration, protégé par authentification, contrôle des rôles et limitation de débit (`RateLimiter`).

---

## 3. Composition de toutes les pages du Front-Office (en commençant par la Page d'Accueil)

### Page 1 — Page d'Accueil (`/` — « La Forge & L'Empreinte »)
Construite comme un fil continu épuré et impactant sur `#f8fafc`, séparé par des filets fins `#e3e8f0`, sans fioritures :
1. **Entête minimaliste (`<header>`)** : Logo de l'ITIG + nom/sigle `ITIG GOMA` en `Montserrat` (`#134e6f`), 4 liens essentiels maximum en `Geist` (`École`, `Filières`, `Réel & Actus`, `Contact`), et un bouton d'action sobre en `#134e6f` (`Admissions` — affiché/adapté selon l'état configuré dans le back-office). Aucun lien vers l'administration.
2. **Acte I — Devise-Manifeste & Plan-Séquence d'Atelier** :
   - Repère discret en `Geist` : `GOMA • DEPUIS 1981 • DON BOSCO`.
   - Devise gravée en `Montserrat` (`#134e6f`) : *Intègre • Travailleur • Instruit • Généreux*.
   - Une phrase courte et directe sur l'identité industrielle et salésienne de l'école.
   - Deux actions sobres : `Découvrir les filières` (`#134e6f`) et `L'esprit de l'école` (lien discret).
   - Juste en dessous : un grand cadre photographique épuré (`border-[#e3e8f0]`) présentant une photographie authentique d'atelier/formation — sans texte ni badge superposé sur l'image.
3. **Acte II — L'Index Monumental des Filières** :
   - Présentation épurée des filières sous forme d'index vertical séparé par des filets `#e3e8f0` :
     - **Mécanique générale**
     - **Mécanique automobile**
     - **Électricité**
     - **Électronique**
     - **Construction** *(prévue / à venir — affichée sobrement avec un repère discret `#2e7d32` « Prochainement » uniquement si activée dans le back-office, ou préparée en base avec statut `upcoming`)*
   - Interaction fluide (`emil-design-eng` + `apple-design`) : au clic ou à la sélection, ouverture nette d'une fiche synthétique (compétences clés, esprit pratique, lien vers la page détaillée de la filière).
4. **Acte III — Repères Vérifiés & Œuvres d'Atelier** :
   - Repères chiffrés/factuels uniquement lorsqu'ils sont renseignés et validés dans le back-office (ex. `1981` fondation, effectifs, réussite, équipements/énergie documentés), en `Montserrat` (`#134e6f`) et légendes `Geist`, séparés par des traits fins `#e3e8f0`.
   - Bloc « Ce qui sort de l'atelier » / réalisations et moments réels : uniquement les éléments publiés dans le back-office (photo nette, date/contexte, note courte). Masqué si vide.
5. **Acte IV — Pédagogie Salésienne, Direction & Seuil d'Admission** :
   - Pédagogie salésienne (Système Préventif : *Raison, Religion, Affection* ; *« Vivre sous le regard de Dieu, le cœur et les mains ouverts »*).
   - Parole de la direction (uniquement si renseignée dans le back-office : nom/titre exact, photo réelle, message sobre) + accès clair aux admissions et aux coordonnées/horaires à Goma.
6. **Pied de page minimaliste (`<footer>`)** : filet `#e3e8f0`, identité de l'ITIG à Goma, liens essentiels, coordonnées officielles (si renseignées), mentions légales/tutelle salésienne.

### Page 2 — L'École & L'Esprit Salésien (`/ecole`)
- Histoire de l'ITIG depuis 1981 à Goma et rattachement salésien (Don Bosco / Vice-Province ACE Saint Joseph).
- Système Préventif (*Raison, Religion, Affection*) et devise *« Intègre • Travailleur • Instruit • Généreux »*.
- Organigramme / équipe de direction et infrastructures : affiché dynamiquement selon les entrées saisies dans le back-office (aucun poste ou nom inventé).

### Page 3 — Filières & Ateliers (`/filieres` et `/filieres/{slug}`)
- Vue d'ensemble des filières techniques : **Mécanique générale**, **Mécanique automobile**, **Électricité**, **Électronique**, et gestion du statut de **Construction** (à venir / en préparation, sans inventer de détails fictifs).
- Page détaillée par filière (`/filieres/{slug}`) : intitulé, statut (active ou prochaine ouverture), objectifs de formation, travaux d'atelier/équipements renseignés, conditions d'accès (si renseignées), et lien direct vers la page Admissions.

### Page 4 — Réel, Réalisations & Actualités (`/actualites` et `/actualites/{slug}`)
- Flux épuré des actualités, événements, projets d'élèves et vie de l'établissement publiés depuis le back-office.
- Filtrage simple par catégorie (si des catégories actives existent) et lecture d'article sobre, centrée sur la lisibilité (`Geist` + `Montserrat`), avec métadonnées SEO dynamiques.

### Page 5 — Admissions & Pré-inscription (`/admissions`)
- Informations officielles d'admission (uniquement celles saisies dans le back-office : périodes, pièces à fournir, consignes du secrétariat).
- Formulaire d'orientation / pré-inscription / demande d'information clair, épuré et accessible, enregistré en base MySQL (`admissions`) avec validation Laravel, protection CSRF et anti-spam/rate-limit.

### Page 6 — Contact & Localisation à Goma (`/contact`)
- Coordonnées officielles (adresse à Goma, téléphone, e-mail, horaires — uniquement si renseignés dans le back-office).
- Formulaire de contact direct stocké en base MySQL (`contact_messages`) et/ou notifié selon la configuration.
- Informations de localisation à Goma (coordonnées/repères vérifiés, sans widget lourd inutile).

### Pages utilitaires & SEO
- `/mentions-legales` et `/politique-de-confidentialite` (contenus éditables depuis le back-office).
- `/sitemap.xml` et `/robots.txt` dynamiques.
- Page `404` sobre et cohérente avec la charte (`#f8fafc`, `#134e6f`, `#e3e8f0`, `Montserrat` + `Geist`), ne révélant jamais l'existence du slug secret.

---

## 4. Back-Office via Slug Secret (Laravel + MySQL)
- Route préfixée dynamiquement par `config('app.admin_slug')` (ex. `/{secret-slug}/...`), lu depuis `ADMIN_SECRET_SLUG` dans `.env`.
- Authentification dédiée, rôles/permissions (`super_admin`, `editor`, etc.), `RateLimiter` sur les tentatives de connexion, pas d'inscription publique.
- Modules de gestion : paramètres globaux & SEO (`settings`), filières (`programs`, incluant `status` : `active`, `upcoming`, `draft`), articles/réalisations (`posts`), demandes d'admission (`admissions`), messages (`contact_messages`), médias/photos.
