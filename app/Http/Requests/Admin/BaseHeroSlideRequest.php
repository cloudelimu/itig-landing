<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Validator;

abstract class BaseHeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canEditContent();
    }

    /**
     * @return array<string, mixed>
     */
    protected function sharedRules(bool $desktopRequired): array
    {
        $urlValidator = function (string $attribute, mixed $value, Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }
            $str = trim((string) $value);
            if (! str_starts_with($str, '/') && ! str_starts_with($str, 'https://')) {
                $fail('L\'URL doit être un chemin relatif (/...) ou commencer par https://.');
            }
        };

        return [
            'position' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'kicker' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:220'],
            'image_desktop' => array_filter([
                $desktopRequired ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:6144',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $this->validateImageGeometry($value, 1920, 1080, 1.55, 2.00, '16:9', $fail);
                },
            ]),
            'image_mobile' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:6144',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $this->validateImageGeometry($value, 1080, 1350, 0.70, 0.90, '4:5', $fail);
                },
            ],
            'image_alt' => ['required', 'string', 'max:200'],
            'focal_x' => ['required', 'integer', 'between:0,100'],
            'focal_y' => ['required', 'integer', 'between:0,100'],
            'overlay_opacity' => ['required', 'integer', 'between:0,80'],
            'cta1_label' => ['nullable', 'string', 'max:80'],
            'cta1_url' => ['nullable', 'string', 'max:255', $urlValidator],
            'cta2_label' => ['nullable', 'string', 'max:80'],
            'cta2_url' => ['nullable', 'string', 'max:255', $urlValidator],
            'forge_title' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre de la slide est obligatoire.',
            'title.max' => 'Le titre ne doit pas dépasser 200 caractères.',
            'description.max' => 'La description ne doit pas dépasser 220 caractères.',
            'image_desktop.required' => 'L\'image desktop (16:9, min. 1920×1080) est obligatoire.',
            'image_desktop.mimes' => 'L\'image desktop doit être au format JPG, PNG ou WebP.',
            'image_desktop.max' => 'L\'image desktop ne doit pas dépasser 6 Mo.',
            'image_mobile.mimes' => 'L\'image mobile doit être au format JPG, PNG ou WebP.',
            'image_mobile.max' => 'L\'image mobile ne doit pas dépasser 6 Mo.',
            'image_alt.required' => 'Le texte alternatif (alt) de l\'image est obligatoire.',
            'focal_x.between' => 'Le point focal horizontal doit être compris entre 0 et 100.',
            'focal_y.between' => 'Le point focal vertical doit être compris entre 0 et 100.',
            'overlay_opacity.between' => 'L\'opacité du voile de lisibilité doit être comprise entre 0 et 80 %.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->boolean('is_active')) {
                return;
            }

            /** @var HeroSlide|null $currentSlide */
            $currentSlide = $this->route('heroSlide');
            $query = HeroSlide::query()->where('is_active', true);

            if ($currentSlide) {
                $query->where('id', '!=', $currentSlide->id);
            }

            if ($query->count() >= HeroSlide::MAX_ACTIVE_SLIDES) {
                $validator->errors()->add(
                    'is_active',
                    'Limite atteinte : 5 slides actives maximum sont autorisées simultanément.'
                );
            }
        });
    }

    private function validateImageGeometry(
        mixed $value,
        int $minWidth,
        int $minHeight,
        float $minRatio,
        float $maxRatio,
        string $ratioLabel,
        Closure $fail
    ): void {
        if (! $value instanceof UploadedFile || ! $value->getRealPath()) {
            return;
        }

        $info = @getimagesize($value->getRealPath());
        if (! is_array($info) || ($info[0] ?? 0) < 1 || ($info[1] ?? 0) < 1) {
            $fail('Impossible de lire les dimensions réelles de l\'image.');

            return;
        }

        [$width, $height] = [$info[0], $info[1]];
        if ($width < $minWidth || $height < $minHeight) {
            $fail("Dimensions insuffisantes ({$width}×{$height}px). Minimum requis : {$minWidth}×{$minHeight}px.");

            return;
        }

        $ratio = $width / $height;
        if ($ratio < $minRatio || $ratio > $maxRatio) {
            $fail("Ratio d'image invalide ({$width}×{$height}px). Format attendu proche de {$ratioLabel}.");
        }
    }
}
