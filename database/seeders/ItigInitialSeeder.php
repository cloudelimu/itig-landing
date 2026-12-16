<?php

namespace Database\Seeders;

use App\Models\KeyFigure;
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

        // 2. Verified Settings (zero invented data; contact/hero photo left empty until filled in Back-Office)
        $settings = [
            // General / Identity
            ['key' => 'school_name', 'value' => 'Institut Technique Industriel de Goma', 'group' => 'general', 'type' => 'text', 'label' => 'Nom officiel de l\'établissement'],
            ['key' => 'school_short_name', 'value' => 'ITIG GOMA', 'group' => 'general', 'type' => 'text', 'label' => 'Sigle affiché'],
            ['key' => 'school_tutelle', 'value' => 'Don Bosco • Vice-Province ACE Saint Joseph', 'group' => 'general', 'type' => 'text', 'label' => 'Tutelle salésienne'],
            ['key' => 'school_motto', 'value' => 'Intègre • Travailleur • Instruit • Généreux', 'group' => 'general', 'type' => 'text', 'label' => 'Devise de l\'école'],
            ['key' => 'hero_eyebrow', 'value' => 'GOMA • DEPUIS 1981 • DON BOSCO', 'group' => 'hero', 'type' => 'text', 'label' => 'Repère d\'ouverture'],
            ['key' => 'hero_lead', 'value' => 'Formation technique industrielle et éducation humaine dans l\'esprit de Saint Jean Bosco, au service des jeunes de Goma.', 'group' => 'hero', 'type' => 'textarea', 'label' => 'Phrase d\'identité'],
            ['key' => 'hero_image_path', 'value' => null, 'group' => 'hero', 'type' => 'image', 'label' => 'Photographie authentique d\'atelier (Accueil)'],
            ['key' => 'hero_image_alt', 'value' => 'Atelier de formation technique de l\'ITIG Don Bosco à Goma', 'group' => 'hero', 'type' => 'text', 'label' => 'Texte alternatif photo d\'accueil'],

            // Admissions
            ['key' => 'admissions_open', 'value' => '1', 'group' => 'admissions', 'type' => 'boolean', 'label' => 'Afficher l\'action Admissions'],
            ['key' => 'admissions_cta_label', 'value' => 'Admissions', 'group' => 'admissions', 'type' => 'text', 'label' => 'Libellé du bouton d\'admission'],
            ['key' => 'admissions_status_note', 'value' => null, 'group' => 'admissions', 'type' => 'textarea', 'label' => 'Période et consignes officielles d\'admission'],
            ['key' => 'admissions_required_docs', 'value' => null, 'group' => 'admissions', 'type' => 'textarea', 'label' => 'Pièces à fournir (une par ligne)'],

            // Contact (strictly null until entered by authorized staff)
            ['key' => 'contact_address', 'value' => null, 'group' => 'contact', 'type' => 'text', 'label' => 'Adresse officielle à Goma'],
            ['key' => 'contact_phone', 'value' => null, 'group' => 'contact', 'type' => 'text', 'label' => 'Téléphone officiel'],
            ['key' => 'contact_email', 'value' => null, 'group' => 'contact', 'type' => 'text', 'label' => 'Adresse e-mail officielle'],
            ['key' => 'contact_hours', 'value' => null, 'group' => 'contact', 'type' => 'text', 'label' => 'Horaires du secrétariat'],
            ['key' => 'contact_location_note', 'value' => null, 'group' => 'contact', 'type' => 'textarea', 'label' => 'Repères de localisation à Goma'],

            // SEO Defaults
            ['key' => 'seo_default_title', 'value' => 'ITIG Don Bosco Goma — Institut Technique Industriel de Goma', 'group' => 'seo', 'type' => 'text', 'label' => 'Titre SEO par défaut'],
            ['key' => 'seo_default_description', 'value' => 'Institut Technique Industriel de Goma (ITIG Don Bosco), fondé en 1981. Filières techniques industrielles et pédagogie salésienne à Goma.', 'group' => 'seo', 'type' => 'textarea', 'label' => 'Meta description par défaut'],
            ['key' => 'seo_home_title', 'value' => 'ITIG Don Bosco Goma — Intègre, Travailleur, Instruit, Généreux', 'group' => 'seo', 'type' => 'text', 'label' => 'Titre SEO Page d\'Accueil'],
            ['key' => 'seo_home_description', 'value' => 'Depuis 1981 à Goma, l\'ITIG Don Bosco forme des techniciens intègres et qualifiés en Mécanique générale, Mécanique automobile, Électricité et Électronique.', 'group' => 'seo', 'type' => 'textarea', 'label' => 'Meta description Page d\'Accueil'],

            // Legal
            ['key' => 'legal_mentions', 'value' => null, 'group' => 'legal', 'type' => 'textarea', 'label' => 'Contenu des mentions légales'],
            ['key' => 'privacy_policy', 'value' => null, 'group' => 'legal', 'type' => 'textarea', 'label' => 'Contenu de la politique de confidentialité'],
        ];

        foreach ($settings as $item) {
            Setting::query()->firstOrCreate(
                ['key' => $item['key']],
                $item
            );
        }

        // 3. Verified Programs (zero invented equipment or statistics)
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

        // 4. Verified Key Figure (only 1981 is a verified fact from dossier; others must be added via Back-Office)
        KeyFigure::query()->firstOrCreate(
            ['value' => '1981', 'label' => 'Fondation à Goma'],
            [
                'context' => 'Œuvre éducative salésienne Don Bosco',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );
    }
}
