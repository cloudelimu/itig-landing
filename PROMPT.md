# Prompt Directeur — Site Web de l'Institut Technique Industriel de Goma (ITIG Don Bosco)

## 0. Règle absolue : zéro donnée inventée
- Aucune statistique fictive, aucun chiffre inventé, aucun faux témoignage, aucun texte de remplissage (`Lorem ipsum` ou texte générique généré pour meubler).
- Toute donnée affichée sur le site doit provenir soit des faits vérifiés fournis dans le dossier de l'ITIG, soit d'une saisie réelle effectuée dans le back-office par l'équipe autorisée de l'école.
- **Affichage conditionnel strict** : si une information, un chiffre, une photo, un article ou une filière n'est pas encore renseigné ou activé dans le back-office, le bloc correspondant reste proprement masqué (jamais rempli par des données factices).
- **Filières** : Mécanique générale, Mécanique automobile, Électricité, Électronique — et préparation de l'architecture/données pour l'ajout prochain de la filière **Construction** (activable/structurable sans casser la sobriété du site).

---

## 1. Direction Artistique & Spécifications d'Exécution 100/10 (Niveau Awwwards / Craft Extrême)

Le site ne doit jamais ressembler à un modèle scolaire générique. Il est conçu comme une **pièce éditoriale et architecturale sur mesure** (« La Forge & L'Empreinte »), où la sobriété radicale met en valeur la matière, la précision industrielle et la noblesse éducative salésienne.

### A. Système Spatial, Rythme & Proportion (`high-end-visual-design` + `apple-design`)
- **Grille architecturale stricte** : conteneur principal maîtrisé (`max-w-6xl` / `1152px` ou `max-w-7xl` / `1280px` avec marges latérales généreuses `px-6 md:px-12`), structuré par des axes verticaux et horizontaux cohérents (`1px solid #e3e8f0`).
- **L'espace négatif comme matière active** : respiration verticale ample entre chaque acte narratif (`py-20 md:py-32`). Aucun entassement de boîtes, aucune carte inutile là où une ligne typographique et un filet fin suffisent.
- **Hiérarchie typographique monumentale (`Montserrat` + `Geist`)** :
  - **Titres héro & devise** (`Montserrat`, `font-bold` / `font-semibold`, `tracking-[-0.03em]`, `leading-[1.05]`) : échelle fluide `clamp(2.25rem, 5vw, 4.5rem)` en `#134e6f`.
  - **Titres de sections & index des filières** (`Montserrat`, `font-semibold`, `tracking-[-0.02em]`, `leading-[1.15]`) : `clamp(1.5rem, 3vw, 2.75rem)`.
  - **Surtitres, repères & métadonnées** (`Geist`, `text-xs`, `uppercase`, `tracking-[0.14em]`, `font-medium`, couleur neutre ou `#2e7d32`).
  - **Corps de texte & éditorial** (`Geist`, `16px` à `18px`, `leading-[1.65]`, largeur de ligne limitée à `62ch–68ch` pour un confort de lecture absolu, couleur `#1e293b`).
  - **Chiffres clés & repères chronologiques** (`Montserrat`, `tabular-nums`, `tracking-[-0.03em]`) pour un alignement optique chirurgical.
- **Discipline chromatique stricte** :
  - `85 %` de surfaces calmes (`#f8fafc` en fond global, `#ffffff` ponctuellement pour les zones de lecture/formulaires).
  - `10 %` d'ancrage institutionnel (`#134e6f` pour les titres majeurs, l'action primaire et les repères structurants).
  - `3 %` de filets structurels (`1px solid #e3e8f0` — zéro ombre portée lourde `shadow-lg`/`shadow-xl`, zéro dégradé tapageur).
  - `2 %` d'accent vivant (`#2e7d32` réservé exclusivement aux états positifs, repères salésiens discrets et statut « Prochainement » de la filière Construction).

### B. Micro-Interactions, Physique du Mouvement & Ingénierie d'Interface (`emil-design-eng` + `build-awwward-quality-sites`)
- **Courbes et durées calibrées** : aucune animation décorative gratuite. Chaque mouvement sert la compréhension spatiale avec des courbes physiques naturelles (`cubic-bezier(0.22, 1, 0.36, 1)`) et des durées courtes (`180ms` à `320ms` pour les interactions, `450ms` maximum pour les révélations de contenu).
- **Transitions GPU-only & zéro saccade** : animer uniquement `transform` et `opacity` (ou `grid-template-rows` fluide pour l'accordéon de l'index des filières) afin d'éviter tout recalcul de mise en page coûteux et tout décalage (`CLS = 0`).
- **Tactilité des contrôles (style Apple)** :
  - Boutons primaires (`#134e6f`) avec retour subtil à l'appui (`active:scale-[0.985]`) et transition douce de luminosité au survol.
  - Liens de navigation avec soulignement fin qui se déploie proprement depuis la gauche (`scaleX`) sans déplacer le texte voisin.
  - États `:focus-visible` nets et accessibles (`outline-2 outline-offset-2 outline-[#134e6f]`) pour la navigation clavier complète.
- **Index monumental des filières (signature interactive)** :
  - Chaque ligne de filière réagit au survol et au clic par un léger décalage typographique maîtrisé (`translate-x-2`), un basculement fluide de l'indicateur (`+` vers `−` en rotation douce), et l'ouverture sans à-coup du panneau synthétique (une seule filière ouverte à la fois).
- **Photographie éditoriale & cadrage** :
  - Ratios maîtrisés (`aspect-[16/9]` ou `aspect-[21/9]` pour le plan-séquence d'atelier, `aspect-[4/3]` pour les œuvres d'atelier), bordure fine `1px solid #e3e8f0`, léger zoom optique très lent et subtil (`scale-[1.015]` sur `600ms`) uniquement sur les éléments cliquables.
  - Chargement optimisé : `loading="eager"` et `fetchpriority="high"` sur l'image principale au-dessus de la ligne de flottaison, `loading="lazy"` et `decoding="async"` sur les suivantes, dimensions explicites (`width` / `height`) pour garantir zéro décalage au chargement.
- **Accessibilité & sobriété système** : support complet de `@media (prefers-reduced-motion: reduce)` désactivant les translations/zooms tout en préservant la lisibilité immédiate.

### C. Critères de Validation Qualité (Checklist 100/10 avant livraison)
Avant de considérer une page terminée, vérifier systématiquement :
1. **Test du bruit visuel** : chaque élément présent a-t-il une fonction informationnelle ou structurelle réelle ? Si non, le supprimer.
2. **Test de lisibilité mobile (`375px`) et grand écran (`1440px+`)** : aucun débordement horizontal, hiérarchie `Montserrat` / `Geist` intacte, zones tactiles d'au moins `44px` de hauteur.
3. **Test de performance & SEO (`seo`)** : un seul `<h1>` sémantique par page, structure HTML5 propre, balises `title`, `meta description`, `canonical`, OpenGraph dynamiques, attributs `alt` descriptifs (issus du back-office) sur toutes les images, score Lighthouse visé ≥ 98/100.
4. **Test d'intégrité des données** : aucune valeur codée en dur qui simulerait une statistique, un nom ou un texte non validé ; tout bloc vide dans MySQL disparaît proprement du rendu Blade.

---

## 2. Charte graphique & stack technique
- **Polices** : `Montserrat` (titres, repères forts, devise, index des filières) + `Geist` (corps de texte, descriptions, formulaires, navigation sobre), chargées proprement avec `font-display: swap` et graisses strictement nécessaires (`400`, `500`, `600`, `700`).
- **Couleurs** :
  - Primaire : `#134e6f`
  - Secondaire : `#2e7d32`
  - Fond principal : `#f8fafc`
  - Bordure fine : `#e3e8f0`
  - Textes sombres neutres : `#111827` / `#1e293b`, surfaces cartes sobres : `#ffffff`.
- **Stack technique** :
  - Backend : **Laravel** (architecture MVC/Services propre, FormRequests, Policies/Middlewares, cache léger sur les paramètres).
  - Base de données : **MySQL** (migrations, clés étrangères, index, statuts `active`, `upcoming`, `draft`, `is_published`).
  - Frontend : **Blade** (composants réutilisables `<x-layout>`, `<x-section-header>`, `<x-program-row>`, etc.) + **Tailwind CSS** (configuration custom avec les tokens de la charte).
  - Back-office : accessible exclusivement via un **slug secret** configuré côté serveur (`config('app.admin_slug')` / `ADMIN_SECRET_SLUG` dans `.env`), sans aucun lien public visible, protégé par authentification, rôles et `RateLimiter`.

---

## 3. Composition de toutes les pages du Front-Office (en commençant par la Page d'Accueil)

### Page 1 — Page d'Accueil (`/` — « La Forge & L'Empreinte »)
Construite comme un fil continu épuré et impactant sur `#f8fafc`, séparé par des filets fins `1px solid #e3e8f0`, sans fioritures :
1. **Entête minimaliste (`<header>`)** : Logo de l'ITIG + sigle `ITIG GOMA` en `Montserrat` (`#134e6f`), 4 liens essentiels maximum en `Geist` (`École`, `Filières`, `Réel & Actus`, `Contact`), et un bouton d'action sobre en `#134e6f` (`Admissions` — affiché/adapté selon l'état configuré dans le back-office). Menu mobile minimaliste plein écran ou tiroir sobre sur `#f8fafc`. Aucun lien vers l'administration.
2. **Acte I — Devise-Manifeste & Plan-Séquence d'Atelier** :
   - Repère discret en `Geist` : `GOMA • DEPUIS 1981 • DON BOSCO`.
   - Devise gravée en `Montserrat` (`#134e6f`) : *Intègre • Travailleur • Instruit • Généreux*.
   - Une phrase courte et directe sur l'identité industrielle et salésienne de l'école (éditable dans le back-office).
   - Deux actions sobres : `Découvrir les filières` (`#134e6f`) et `L'esprit de l'école` (lien discret).
   - Juste en dessous : un grand cadre photographique épuré (`border border-[#e3e8f0]`) présentant une photographie authentique d'atelier/formation — sans texte ni badge superposé sur l'image.
3. **Acte II — L'Index Monumental des Filières** :
   - Présentation épurée des filières sous forme d'index vertical séparé par des filets `1px solid #e3e8f0` :
     - **Mécanique générale**
     - **Mécanique automobile**
     - **Électricité**
     - **Électronique**
     - **Construction** *(prévue / à venir — affichée sobrement avec un repère discret `#2e7d32` « Prochainement » uniquement si activée en statut `upcoming` dans le back-office)*
   - Interaction fluide (`emil-design-eng` + `apple-design`) : au clic ou à la sélection clavier, ouverture nette d'une fiche synthétique (compétences clés, esprit pratique, lien vers la page détaillée de la filière). Une seule filière ouverte à la fois.
4. **Acte III — Repères Vérifiés & Œuvres d'Atelier** :
   - Repères chiffrés/factuels uniquement lorsqu'ils sont renseignés et validés dans le back-office (ex. `1981` fondation, effectifs, réussite, équipements/énergie documentés), en `Montserrat` (`#134e6f`, `tabular-nums`) et légendes `Geist`, séparés par des traits fins `#e3e8f0`.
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
- Filtrage simple par catégorie (si des catégories actives existent) et lecture d'article sobre, centrée sur la lisibilité (`Geist` + `Montserrat`, colonne `max-w-3xl`), avec métadonnées SEO dynamiques.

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
