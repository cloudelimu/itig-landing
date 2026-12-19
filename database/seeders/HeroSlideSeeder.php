<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Models\Setting;
use App\Services\HeroImageService;
use App\Services\SiteContextService;
use GdImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class HeroSlideSeeder extends Seeder
{
    public function run(HeroImageService $imageService, SiteContextService $siteContext): void
    {
        // Global hero settings
        Setting::updateOrCreate(
            ['key' => 'hero_scroll_hint'],
            [
                'value' => 'Défiler pour explorer',
                'group' => 'hero',
                'type' => 'text',
                'label' => 'Texte d\'indice de scroll du Hero',
            ]
        );

        Setting::updateOrCreate(
            ['key' => 'hero_show_dots'],
            [
                'value' => '1',
                'group' => 'hero',
                'type' => 'boolean',
                'label' => 'Afficher les points de navigation du Hero',
            ]
        );

        $siteContext->clearCache();

        // Replace previous test slides and clean old hero folders
        HeroSlide::query()->each(function (HeroSlide $old) use ($imageService): void {
            $imageService->deleteSlideAssets($old);
            $old->delete();
        });
        Storage::disk('public')->deleteDirectory('hero');

        $slidesData = [
            [
                'position' => 1,
                'is_active' => true,
                'kicker' => 'GOMA • DEPUIS 1981 • DON BOSCO',
                'title' => 'Intègre, Travailleur, {{Instruit}}, Généreux',
                'description' => "Fondé en 1981 à Goma par les Salésiens de Don Bosco, l'ITIG forme des techniciens qualifiés alliant maîtrise d'atelier et droiture morale.",
                'image_alt' => "Architecture et ateliers de formation technique de l'ITIG Don Bosco à Goma",
                'focal_x' => 50,
                'focal_y' => 48,
                'overlay_opacity' => 44,
                'cta1_label' => 'Découvrir les filières',
                'cta1_url' => '/filieres',
                'cta2_label' => 'L\'esprit de l\'école',
                'cta2_url' => '/ecole',
                'forge_title' => true,
                'palette' => [[15, 76, 117], [20, 64, 90]],
            ],
            [
                'position' => 2,
                'is_active' => true,
                'kicker' => 'MÉCANIQUE GÉNÉRALE & USINAGE',
                'title' => 'La précision du geste {{industriel}}',
                'description' => 'Tournage, fraisage, ajustage et lecture de plans : nos élèves apprennent la rigueur du millimètre directement sur machines-outils.',
                'image_alt' => 'Atelier de mécanique générale et usinage de précision à l\'ITIG Don Bosco',
                'focal_x' => 52,
                'focal_y' => 50,
                'overlay_opacity' => 48,
                'cta1_label' => 'Mécanique générale',
                'cta1_url' => '/filieres/mecanique-generale',
                'cta2_label' => 'Admissions',
                'cta2_url' => '/admissions',
                'forge_title' => false,
                'palette' => [[20, 64, 90], [31, 88, 120]],
            ],
            [
                'position' => 3,
                'is_active' => true,
                'kicker' => 'MÉCANIQUE AUTOMOBILE',
                'title' => 'Maîtriser le diagnostic et la {{propulsion}}',
                'description' => 'Maintenance moteur, systèmes embarqués et conception pratique en atelier pour répondre aux besoins réels de mobilité au Nord-Kivu.',
                'image_alt' => 'Atelier de mécanique automobile de l\'ITIG Don Bosco Goma',
                'focal_x' => 48,
                'focal_y' => 52,
                'overlay_opacity' => 46,
                'cta1_label' => 'Mécanique automobile',
                'cta1_url' => '/filieres/mecanique-automobile',
                'cta2_label' => null,
                'cta2_url' => null,
                'forge_title' => false,
                'palette' => [[15, 76, 117], [27, 122, 48]],
            ],
            [
                'position' => 4,
                'is_active' => true,
                'kicker' => 'ÉLECTRICITÉ & ÉLECTRONIQUE',
                'title' => 'Concevoir les systèmes {{de commande}}',
                'description' => 'Installations industrielles, automatismes et électronique appliquée : une formation structurée autour de la sécurité et du schéma normalisé.',
                'image_alt' => 'Bancs d\'essai et travaux pratiques en électricité et électronique à l\'ITIG',
                'focal_x' => 50,
                'focal_y' => 50,
                'overlay_opacity' => 46,
                'cta1_label' => 'Toutes les filières',
                'cta1_url' => '/filieres',
                'cta2_label' => 'Actualités',
                'cta2_url' => '/actualites',
                'forge_title' => false,
                'palette' => [[31, 88, 120], [15, 76, 117]],
            ],
            [
                'position' => 5,
                'is_active' => true,
                'kicker' => 'PÉDAGOGIE SALÉSIENNE • DON BOSCO',
                'title' => 'Raison, Religion et {{Affection}}',
                'description' => '« Vivre sous le regard de Dieu, le cœur et les mains ouverts » : former des citoyens honnêtes et des professionnels bâtisseurs.',
                'image_alt' => 'Vie éducative salésienne à l\'Institut Technique Industriel de Goma',
                'focal_x' => 50,
                'focal_y' => 45,
                'overlay_opacity' => 45,
                'cta1_label' => 'Rejoindre l\'ITIG',
                'cta1_url' => '/admissions',
                'cta2_label' => 'Nous contacter',
                'cta2_url' => '/contact',
                'forge_title' => true,
                'palette' => [[27, 122, 48], [15, 76, 117]],
            ],
        ];

        foreach ($slidesData as $item) {
            $folder = 'seed-slide-'.$item['position'];
            [$c1, $c2] = $item['palette'];

            $desktopCanvas = $this->renderArchitecturalPlate(1920, 1080, $c1, $c2, $item['position']);
            $desktopProcessed = $imageService->processGdCanvas($desktopCanvas, 'desktop', $folder);
            imagedestroy($desktopCanvas);

            $mobileCanvas = $this->renderArchitecturalPlate(1080, 1350, $c1, $c2, $item['position']);
            $mobileProcessed = $imageService->processGdCanvas($mobileCanvas, 'mobile', $folder);
            imagedestroy($mobileCanvas);

            HeroSlide::create([
                'position' => $item['position'],
                'is_active' => $item['is_active'],
                'kicker' => $item['kicker'],
                'title' => $item['title'],
                'description' => $item['description'],
                'image_desktop' => $desktopProcessed['main_path'],
                'image_mobile' => $mobileProcessed['main_path'],
                'image_desktop_variants' => $desktopProcessed['variants'],
                'image_mobile_variants' => $mobileProcessed['variants'],
                'image_alt' => $item['image_alt'],
                'dominant_color' => $desktopProcessed['dominant_color'],
                'focal_x' => $item['focal_x'],
                'focal_y' => $item['focal_y'],
                'overlay_opacity' => $item['overlay_opacity'],
                'cta1_label' => $item['cta1_label'],
                'cta1_url' => $item['cta1_url'],
                'cta2_label' => $item['cta2_label'],
                'cta2_url' => $item['cta2_url'],
                'forge_title' => $item['forge_title'],
            ]);
        }

        HeroSlide::clearHeroCache();
    }

    /**
     * Render a clean architectural blueprint/workshop plate in GD until real photos are uploaded.
     *
     * @param  array{0:int,1:int,2:int}  $c1
     * @param  array{0:int,1:int,2:int}  $c2
     */
    private function renderArchitecturalPlate(int $w, int $h, array $c1, array $c2, int $seed): GdImage
    {
        $img = imagecreatetruecolor($w, $h);
        imageantialias($img, true);

        // Smooth diagonal gradient
        for ($y = 0; $y < $h; $y++) {
            $t = $y / max(1, $h - 1);
            $r = (int) round($c1[0] + ($c2[0] - $c1[0]) * $t);
            $g = (int) round($c1[1] + ($c2[1] - $c1[1]) * $t);
            $b = (int) round($c1[2] + ($c2[2] - $c1[2]) * $t);
            $lineColor = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $w, $y, $lineColor);
        }

        // Architectural blueprint grid & geometric workshop rings
        $gridCol = imagecolorallocatealpha($img, 143, 208, 240, 108);
        $step = (int) round($w / 16);
        for ($x = $step; $x < $w; $x += $step) {
            imageline($img, $x, 0, $x, $h, $gridCol);
        }
        for ($y = $step; $y < $h; $y += $step) {
            imageline($img, 0, $y, $w, $y, $gridCol);
        }

        $ringCol = imagecolorallocatealpha($img, 255, 255, 255, 98);
        $cx = (int) round($w * (0.45 + ($seed % 3) * 0.05));
        $cy = (int) round($h * 0.5);
        $baseR = (int) round(min($w, $h) * 0.34);
        imageellipse($img, $cx, $cy, $baseR * 2, $baseR * 2, $ringCol);
        imageellipse($img, $cx, $cy, (int) ($baseR * 1.4), (int) ($baseR * 1.4), $ringCol);

        return $img;
    }
}
