<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Models\KeyFigure;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ItigInitialSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Initial Super Admin from .env
        $adminEmail = env('ADMIN_INITIAL_EMAIL', 'direction@itig-goma.cd');
        $adminName = env('ADMIN_INITIAL_NAME', 'Direction ITIG Goma');
        $adminPass = env('ADMIN_INITIAL_PASSWORD', 'ChangeMe@ITIG1981!');

        User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPass),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        // 2. Verified Settings (location only; phone/email managed from Back-Office)
        $settings = [
            ['key' => 'school_name', 'value' => 'Institut Technique Industriel de Goma', 'group' => 'general', 'type' => 'text', 'label' => 'Nom officiel de l\'établissement'],
            ['key' => 'school_short_name', 'value' => 'ITIG Don Bosco', 'group' => 'general', 'type' => 'text', 'label' => 'Nom affiché dans l\'entête'],
            ['key' => 'school_tutelle', 'value' => 'Don Bosco • Vice-Province ACE Saint Joseph', 'group' => 'general', 'type' => 'text', 'label' => 'Tutelle salésienne'],
            ['key' => 'school_motto', 'value' => 'Intègre • Travailleur • Instruit • Généreux', 'group' => 'general', 'type' => 'text', 'label' => 'Devise de l\'école'],
            ['key' => 'hero_eyebrow', 'value' => 'GOMA • DEPUIS 1981 • DON BOSCO', 'group' => 'hero', 'type' => 'text', 'label' => 'Repère d\'ouverture'],
            ['key' => 'hero_lead', 'value' => 'Formation technique industrielle et éducation humaine dans l\'esprit de Saint Jean Bosco, au service des jeunes de Goma.', 'group' => 'hero', 'type' => 'textarea', 'label' => 'Phrase d\'identité'],
            ['key' => 'hero_image_path', 'value' => null, 'group' => 'hero', 'type' => 'image', 'label' => 'Photographie authentique d\'atelier (secours)'],
            ['key' => 'hero_image_alt', 'value' => 'Atelier de formation technique de l\'ITIG Don Bosco à Goma', 'group' => 'hero', 'type' => 'text', 'label' => 'Texte alternatif photo d\'accueil'],

            // Admissions
            ['key' => 'admissions_open', 'value' => '1', 'group' => 'admissions', 'type' => 'boolean', 'label' => 'Afficher l\'action Admissions'],
            ['key' => 'admissions_cta_label', 'value' => 'Admissions', 'group' => 'admissions', 'type' => 'text', 'label' => 'Libellé du bouton d\'admission'],
            ['key' => 'admissions_status_note', 'value' => null, 'group' => 'admissions', 'type' => 'textarea', 'label' => 'Période et consignes officielles d\'admission'],
            ['key' => 'admissions_required_docs', 'value' => null, 'group' => 'admissions', 'type' => 'textarea', 'label' => 'Pièces à fournir (une par ligne)'],

            // Contact (location only by default; phone & email managed via Back-Office)
            ['key' => 'contact_address', 'value' => 'Commune de Karisimbi, Goma, Nord-Kivu, RDC', 'group' => 'contact', 'type' => 'text', 'label' => 'Adresse officielle à Goma'],
            ['key' => 'contact_phone', 'value' => null, 'group' => 'contact', 'type' => 'text', 'label' => 'Téléphone officiel'],
            ['key' => 'contact_email', 'value' => null, 'group' => 'contact', 'type' => 'text', 'label' => 'Adresse e-mail officielle'],
            ['key' => 'contact_hours', 'value' => null, 'group' => 'contact', 'type' => 'text', 'label' => 'Horaires du secrétariat'],
            ['key' => 'contact_location_note', 'value' => 'À proximité de l\'aéroport international de Goma.', 'group' => 'contact', 'type' => 'textarea', 'label' => 'Repères de localisation à Goma'],

            // SEO Defaults
            ['key' => 'seo_default_title', 'value' => 'ITIG Don Bosco — Institut Technique Industriel de Goma', 'group' => 'seo', 'type' => 'text', 'label' => 'Titre SEO par défaut'],
            ['key' => 'seo_default_description', 'value' => 'Institut Technique Industriel de Goma (ITIG Don Bosco), fondé en 1981. Filières techniques industrielles et pédagogie salésienne à Goma.', 'group' => 'seo', 'type' => 'textarea', 'label' => 'Meta description par défaut'],
            ['key' => 'seo_home_title', 'value' => 'ITIG Don Bosco — Intègre, Travailleur, Instruit, Généreux', 'group' => 'seo', 'type' => 'text', 'label' => 'Titre SEO Page d\'Accueil'],
            ['key' => 'seo_home_description', 'value' => 'Depuis 1981 à Goma, l\'ITIG Don Bosco forme des techniciens intègres et qualifiés en Mécanique générale, Mécanique automobile, Électricité et Électronique.', 'group' => 'seo', 'type' => 'textarea', 'label' => 'Meta description Page d\'Accueil'],

            // Legal
            ['key' => 'legal_mentions', 'value' => null, 'group' => 'legal', 'type' => 'textarea', 'label' => 'Contenu des mentions légales'],
            ['key' => 'privacy_policy', 'value' => null, 'group' => 'legal', 'type' => 'textarea', 'label' => 'Contenu de la politique de confidentialité'],
        ];

        foreach ($settings as $item) {
            Setting::query()->updateOrCreate(
                ['key' => $item['key']],
                $item
            );
        }

        // 3. Verified Programs
        $programs = [
            [
                'slug' => 'mecanique-generale',
                'name' => 'Mécanique générale',
                'short_name' => 'Mécanique générale',
                'code' => '01',
                'status' => Program::STATUS_ACTIVE,
                'summary' => 'Formation technique aux procédés d\'usinage, d\'ajustage, de lecture de plans et de maintenance industrielle en atelier.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'mecanique-automobile',
                'name' => 'Mécanique automobile',
                'short_name' => 'Mécanique automobile',
                'code' => '02',
                'status' => Program::STATUS_ACTIVE,
                'summary' => 'Apprentissage pratique du diagnostic, de l\'entretien et de la réparation des systèmes mécaniques et moteurs.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'electricite',
                'name' => 'Électricité',
                'short_name' => 'Électricité',
                'code' => '03',
                'status' => Program::STATUS_ACTIVE,
                'summary' => 'Maîtrise des installations électriques, du câblage industriel et domestique, et des normes de sécurité.',
                'sort_order' => 3,
            ],
            [
                'slug' => 'electronique',
                'name' => 'Électronique',
                'short_name' => 'Électronique',
                'code' => '04',
                'status' => Program::STATUS_ACTIVE,
                'summary' => 'Étude des circuits, mesures, composants et systèmes électroniques appliqués aux besoins techniques actuels.',
                'sort_order' => 4,
            ],
            [
                'slug' => 'construction',
                'name' => 'Construction',
                'short_name' => 'Construction',
                'code' => '05',
                'status' => Program::STATUS_UPCOMING,
                'summary' => 'Filière en préparation pour élargir l\'offre technique de l\'ITIG Don Bosco à Goma.',
                'sort_order' => 5,
            ],
        ];

        foreach ($programs as $program) {
            Program::query()->firstOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }

        // 4. Verified Key Figures from Salesian ACE portal (no solar mention)
        $figures = [
            ['value' => '1981', 'label' => 'Fondation à Goma', 'context' => 'Œuvre éducative salésienne Don Bosco', 'sort_order' => 1],
            ['value' => '~1 200', 'label' => 'Élèves inscrits par an', 'context' => 'Enseignement technique et professionnel', 'sort_order' => 2],
            ['value' => '50+', 'label' => 'Techniciens diplômés par an', 'context' => 'Préparation aux épreuves de l\'Examen d\'État', 'sort_order' => 3],
        ];

        foreach ($figures as $fig) {
            KeyFigure::query()->firstOrCreate(
                ['value' => $fig['value'], 'label' => $fig['label']],
                [
                    'context' => $fig['context'],
                    'is_active' => true,
                    'sort_order' => $fig['sort_order'],
                ]
            );
        }

        // 5. Initial Hero Slides (editable & image-uploadable from Back-Office)
        if (HeroSlide::query()->count() === 0) {
            HeroSlide::create([
                'position' => 1,
                'kicker' => 'GOMA • DEPUIS 1981 • DON BOSCO',
                'title' => 'Intègre • Travailleur • Instruit • Généreux',
                'description' => 'Formation technique industrielle et éducation humaine dans l\'esprit de Saint Jean Bosco, au service des jeunes de Goma.',
                'image_alt' => 'Institut Technique Industriel de Goma, ITIG Don Bosco',
                'cta1_label' => 'Découvrir les filières',
                'cta1_url' => '/filieres',
                'is_active' => true,
            ]);

            HeroSlide::create([
                'position' => 2,
                'kicker' => 'L\'ATELIER COMME ÉCOLE DE VIE',
                'title' => 'La précision du geste, la droiture du cœur',
                'description' => 'Mécanique générale, Mécanique automobile, Électricité et Électronique : quatre ateliers en activité pour bâtir l\'avenir technique du Nord-Kivu.',
                'image_alt' => 'Formation technique dans les ateliers de l\'ITIG Don Bosco à Goma',
                'cta1_label' => 'L\'esprit de l\'école',
                'cta1_url' => '/ecole',
                'is_active' => true,
            ]);
        }

        // 6. Creative verified news & workshop achievements (zero solar mention)
        $autoProgram = Program::query()->where('slug', 'mecanique-automobile')->first();
        $elecProgram = Program::query()->where('slug', 'electronique')->first();

        $posts = [
            [
                'slug' => 'prototypes-made-in-goma-madmax-lynx-m13',
                'title' => '« Made in Goma » : quand l\'atelier automobile donne vie aux prototypes MadMax et Lynx M13',
                'type' => Post::TYPE_ATELIER_WORK,
                'category' => 'Atelier Automobile',
                'program_id' => $autoProgram?->id,
                'context_note' => 'Atelier Mécanique automobile • Construction sur châssis et récupération',
                'excerpt' => 'À partir de pièces mécaniques reconditionnées et d\'un travail patient d\'usinage, les élèves et formateurs ont assemblé des véhicules utilitaires conçus et testés à Goma.',
                'body' => "Dans les travées de l'atelier automobile de l'ITIG Don Bosco, la théorie rencontre la matière brute. Les projets MadMax et Lynx M13 illustrent l'ingéniosité des apprenants : conception du châssis, adaptation de la transmission, câblage et mise au point sur piste.\n\nAu-delà de la prouesse mécanique, ces réalisations traduisent une conviction salésienne simple : former des techniciens capables de répondre avec rigueur et créativité aux besoins concrets de leur ville.",
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'slug' => 'journee-portes-ouvertes-ateliers-goma',
                'title' => 'Journée Portes Ouvertes : les ateliers à ciel ouvert devant la communauté de Goma',
                'type' => Post::TYPE_EVENT,
                'category' => 'Vie de l\'école',
                'program_id' => $elecProgram?->id,
                'context_note' => 'Exposition technique • Démonstrations d\'élèves',
                'excerpt' => 'Machines locales, bancs d\'essai, systèmes domotiques et montages industriels : lors des portes ouvertes, chaque filière présente le fruit de son travail en atelier.',
                'body' => "Parents, partenaires industriels et anciens élèves sont invités à parcourir les différents ateliers de l'ITIG Don Bosco. Chaque section expose ses réalisations pratiques et explique les procédés de fabrication, de mesure ou de câblage.\n\nCes rencontres renforcent le lien entre l'école et le tissu économique de Goma tout en valorisant le savoir-faire des jeunes techniciens.",
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(25),
            ],
            [
                'slug' => 'fete-de-don-bosco-fraternite-goma',
                'title' => 'Fête de Don Bosco : fraternité d\'atelier, sport et mémoire salésienne',
                'type' => Post::TYPE_NEWS,
                'category' => 'Esprit Salésien',
                'program_id' => null,
                'context_note' => 'Communauté éducative • Goma',
                'excerpt' => 'Chaque année, élèves, formateurs et anciens élèves célèbrent Saint Jean Bosco autour de rencontres sportives, culturelles et spirituelles.',
                'body' => "Fidèle au Système Préventif — Raison, Religion, Affection — l'ITIG Don Bosco fait de la fête de son fondateur un temps fort de cohésion.\n\nTournois sportifs, prises de parole et célébrations rappellent que l'excellence technique n'a de sens que lorsqu'elle s'accompagne d'humanité, d'intégrité et de générosité.",
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(40),
            ],
            [
                'slug' => 'preparation-examen-etat-technique',
                'title' => 'Vers l\'Examen d\'État : la rigueur du geste juste jusqu\'aux épreuves nationales',
                'type' => Post::TYPE_NEWS,
                'category' => 'Académique',
                'program_id' => null,
                'context_note' => 'Cycle technique secondaire • Nord-Kivu',
                'excerpt' => 'En classe de fin de cycle, les travaux dirigés et épreuves pratiques en atelier préparent les candidats aux exigences de l\'Examen d\'État.',
                'body' => "Depuis 1981, l'ITIG Don Bosco accompagne ses élèves vers la qualification technique et la réussite aux épreuves nationales. Les évaluations continues en atelier garantissent la maîtrise des normes de sécurité, de lecture de plans et de diagnostic.",
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now()->subDays(55),
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->firstOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }
    }
}
