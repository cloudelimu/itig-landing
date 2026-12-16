# Prompt Directeur (Édition 9.9/10) — Site Web de l'Institut Technique Industriel de Goma (ITIG Don Bosco)

## 0. Règle absolue : zéro donnée inventée
- Aucune statistique fictive, aucun chiffre inventé, aucun faux témoignage, aucun texte de remplissage (`Lorem ipsum` ou données génériques générées pour meubler).
- Toute donnée affichée sur le site doit provenir soit des faits vérifiés fournis dans le dossier de l'ITIG, soit d'une saisie réelle effectuée dans le back-office par l'équipe autorisée de l'école.
- **Affichage conditionnel strict** : si une information, un chiffre, une photo, un article ou une filière n'est pas encore renseigné ou activé dans le back-office, le bloc correspondant reste proprement masqué (jamais rempli par des données factices).
- **Filières** : Mécanique générale, Mécanique automobile, Électricité, Électronique — et préparation de la filière **Construction** (activable/structurable avec statut `upcoming` « Prochainement » en `#2e7d32` sans casser la sobriété du site).

---

## 1. Direction Artistique 9.9/10 : Ce qui sépare un 6/10 d'un 9.9/10
Pour atteindre un niveau **9.9/10** (sobre, éditorial, digne d'une grande école technique salésienne et des standards `high-end-visual-design`, `apple-design`, `build-awwward-quality-sites`, `emil-design-eng` et `seo`) :
1. **Éliminer l'aspect « template SaaS »** :
   - Remplacer les headers flottants en pilule (`rounded-full` / `rounded-2xl`) par une barre pleine-largeur franche et posée sur la ligne avec filet inférieur `1px solid #e3e8f0`.
   - Supprimer la grille quadrillée d'arrière-plan qui donne un rendu wireframe ; garder un fond `#f8fafc` pur, calme et continu.
   - Éviter l'accumulation de gros blocs sombres `#134e6f` très arrondis qui se répètent d'une page à l'autre : réserver `#134e6f` à la structure typographique forte, aux actions principales et à un seul bloc d'ancrage ciblé par zone.
   - Corriger systématiquement l'échappement d'entités HTML (`&#039;`, `&amp;`) dans les balises `<title>` et métadonnées.
2. **Matière photographique réelle & sans fioriture** :
   - Intégrer de vraies photographies d'ateliers, d'équipements, de travaux d'élèves et de la vie de l'ITIG à Goma (chargées depuis le back-office / stockage Laravel), avec `loading="eager"` + `fetchpriority="high"` sur l'image principale et `loading="lazy"` + `decoding="async"` sur les suivantes.
   - Zéro texte ou badge superposé par-dessus les photographies : l'image reste nette, encadrée d'un filet fin `1px solid #e3e8f0`, avec légende sobre en dessous lorsque pertinente.
3. **Mouvement et ingénierie d'interface (`emil-design-eng` + `apple-design`)** :
   - Courbes naturelles (`cubic-bezier(0.22, 1, 0.36, 1)`), durées courtes (`180ms–350ms`), transitions sur `transform` et `opacity` (ou `grid-template-rows` pour l'accordéon des filières) garantissant `CLS = 0`.
   - Retour tactile discret (`active:scale-[0.985]`), focus clavier net (`:focus-visible`) et prise en charge complète de `@media (prefers-reduced-motion: reduce)`.

---

## 2. Charte Graphique & Stack Technique
- **Polices** : `Montserrat` (titres, devise, repères forts, index des filières) + `Geist` (corps de texte, descriptions, formulaires, navigation sobre), avec `font-display: swap`.
- **Couleurs** :
  - Primaire : `#134e6f`
  - Secondaire : `#2e7d32`
  - Fond principal : `#f8fafc`
  - Bordure fine : `#e3e8f0`
  - Neutres de lecture : `#111827` / `#1e293b`, surfaces contrastées sobres : `#ffffff`.
- **Stack technique** :
  - Backend : **Laravel** (routes, contrôleurs/services, FormRequests, Policies/Middlewares, `RateLimiter`).
  - Base de données : **MySQL** (migrations, relations, index, statuts `active`, `upcoming`, `draft`, `is_published`).
  - Frontend : **Blade** + **Tailwind CSS**.
  - Back-office : accessible exclusivement via un **slug secret** (`config('app.admin_slug')` / `ADMIN_SECRET_SLUG` dans `.env`), sans aucun lien public visible.

---

## 3. Composition de toutes les pages du Front-Office (en commençant par la Page d'Accueil)

### Page 1 — Page d'Accueil (`/`)
1. **Entête (`<header>`)** : barre pleine-largeur sobre sur `#f8fafc` avec filet `1px solid #e3e8f0` — logo de l'ITIG + `ITIG GOMA` en `Montserrat` (`#134e6f`), 4 liens essentiels maximum en `Geist` (`École`, `Filières`, `Réel & Actus`, `Contact`), bouton `Admissions` sobre en `#134e6f` (selon configuration back-office). Aucun lien vers le back-office.
2. **Acte I — Devise-Manifeste & Photographie d'Atelier** :
   - Repère `Geist` : `GOMA • DEPUIS 1981 • DON BOSCO`.
   - Devise en `Montserrat` (`#134e6f`) : *Intègre • Travailleur • Instruit • Généreux*.
   - Phrase courte et factuelle sur l'identité industrielle et salésienne de l'école + deux actions (`Découvrir les filières` en `#134e6f` et `L'esprit de l'école`).
   - Grande photographie authentique de l'école/atelier encadrée de `1px solid #e3e8f0`, sans texte ni badge superposé.
3. **Acte II — L'Index Monumental des Filières** :
   - Index vertical séparé par des filets `1px solid #e3e8f0` : **Mécanique générale**, **Mécanique automobile**, **Électricité**, **Électronique**, et **Construction** *(affichée sobrement avec repère `#2e7d32` « Prochainement » si activée en `upcoming` dans le back-office)*.
   - Ouverture fluide d'une seule fiche synthétique à la fois (compétences, pratique d'atelier, lien vers la fiche détaillée).
4. **Acte III — Repères Vérifiés & Œuvres d'Atelier** :
   - Chiffres/repères factuels uniquement s'ils sont saisis et validés dans le back-office (`Montserrat` `tabular-nums` en `#134e6f` + légende `Geist`, séparés par des filets `#e3e8f0`).
   - Réalisations et moments réels publiés dans le back-office (photo nette, date/contexte, note courte) ; masqué si vide.
5. **Acte IV — Pédagogie Salésienne, Direction & Seuil d'Admission** :
   - Système Préventif (*Raison, Religion, Affection* ; *« Vivre sous le regard de Dieu, le cœur et les mains ouverts »*).
   - Parole de la direction (si renseignée dans le back-office : nom/titre exact, photo réelle, message sobre) + accès clair aux admissions, coordonnées et horaires à Goma.
6. **Pied de page (`<footer>`)** : filet `#e3e8f0`, identité de l'ITIG à Goma, liens essentiels, coordonnées officielles (si renseignées), tutelle salésienne.

### Page 2 — L'École & L'Esprit Salésien (`/ecole`)
- Histoire de l'ITIG depuis 1981 à Goma, rattachement salésien (Don Bosco / Vice-Province ACE Saint Joseph), Système Préventif et devise.
- Équipe de direction et infrastructures affichées dynamiquement selon les saisies validées dans le back-office (aucun nom ou donnée inventée).

### Page 3 — Filières & Ateliers (`/filieres` et `/filieres/{slug}`)
- Présentation des filières : **Mécanique générale**, **Mécanique automobile**, **Électricité**, **Électronique**, et **Construction** (à venir / en préparation).
- Page détaillée par filière : statut, objectifs, ateliers/équipements renseignés, conditions d'accès (si renseignées), lien vers `/admissions`.

### Page 4 — Réel, Réalisations & Actualités (`/actualites` et `/actualites/{slug}`)
- Flux des actualités, événements et réalisations publiés depuis le back-office, filtrage simple par catégorie active, lecture d'article sobre (`max-w-3xl`) et SEO dynamique.

### Page 5 — Admissions & Pré-inscription (`/admissions`)
- Consignes officielles d'admission saisies dans le back-office (uniquement si renseignées) et formulaire d'orientation/pré-inscription enregistré en base MySQL (`admissions`) avec validation, CSRF et `RateLimiter`.

### Page 6 — Contact & Localisation à Goma (`/contact`)
- Coordonnées officielles (si renseignées dans le back-office), localisation à Goma et formulaire de contact enregistré en base MySQL (`contact_messages`).

### Pages utilitaires & SEO
- `/mentions-legales`, `/politique-de-confidentialite`, `/sitemap.xml`, `/robots.txt` et page `404` sobre sans aucune fuite sur le slug secret.
