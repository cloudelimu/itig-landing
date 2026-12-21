<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            if (! Schema::hasColumn('hero_slides', 'position')) {
                $table->unsignedInteger('position')->default(0)->after('id')->index();
            }
            if (! Schema::hasColumn('hero_slides', 'kicker')) {
                $table->string('kicker', 120)->nullable()->after('is_active');
            }
            if (! Schema::hasColumn('hero_slides', 'description')) {
                $table->string('description', 220)->nullable()->after('title');
            }
            if (! Schema::hasColumn('hero_slides', 'image_desktop')) {
                $table->string('image_desktop')->nullable()->after('description');
            }
            if (! Schema::hasColumn('hero_slides', 'image_mobile')) {
                $table->string('image_mobile')->nullable()->after('image_desktop');
            }
            if (! Schema::hasColumn('hero_slides', 'image_desktop_variants')) {
                $table->json('image_desktop_variants')->nullable()->after('image_mobile');
            }
            if (! Schema::hasColumn('hero_slides', 'image_mobile_variants')) {
                $table->json('image_mobile_variants')->nullable()->after('image_desktop_variants');
            }
            if (! Schema::hasColumn('hero_slides', 'dominant_color')) {
                $table->string('dominant_color', 7)->default('#0f4c75')->after('image_alt');
            }
            if (! Schema::hasColumn('hero_slides', 'focal_x')) {
                $table->unsignedTinyInteger('focal_x')->default(50)->after('dominant_color');
            }
            if (! Schema::hasColumn('hero_slides', 'focal_y')) {
                $table->unsignedTinyInteger('focal_y')->default(50)->after('focal_x');
            }
            if (! Schema::hasColumn('hero_slides', 'overlay_opacity')) {
                $table->unsignedTinyInteger('overlay_opacity')->default(45)->after('focal_y');
            }
            if (! Schema::hasColumn('hero_slides', 'cta1_label')) {
                $table->string('cta1_label', 80)->nullable()->after('overlay_opacity');
            }
            if (! Schema::hasColumn('hero_slides', 'cta1_url')) {
                $table->string('cta1_url', 255)->nullable()->after('cta1_label');
            }
            if (! Schema::hasColumn('hero_slides', 'cta2_label')) {
                $table->string('cta2_label', 80)->nullable()->after('cta1_url');
            }
            if (! Schema::hasColumn('hero_slides', 'cta2_url')) {
                $table->string('cta2_url', 255)->nullable()->after('cta2_label');
            }
            if (! Schema::hasColumn('hero_slides', 'forge_title')) {
                $table->boolean('forge_title')->default(false)->after('cta2_url');
            }
        });

        // Migrate legacy column values if any exist
        DB::table('hero_slides')->orderBy('id')->get()->each(function (object $row, int $index): void {
            DB::table('hero_slides')->where('id', $row->id)->update([
                'position' => $row->sort_order ?? ($index + 1),
                'kicker' => $row->eyebrow ?? null,
                'description' => $row->subtitle ? mb_substr((string) $row->subtitle, 0, 220) : null,
                'image_desktop' => $row->image_path ?? null,
                'cta1_label' => $row->cta_label ?? null,
                'cta1_url' => $row->cta_url ?? null,
                'image_alt' => $row->image_alt ?: 'Atelier de formation technique ITIG Don Bosco Goma',
            ]);
        });

        Schema::table('hero_slides', function (Blueprint $table) {
            if (Schema::hasColumn('hero_slides', 'sort_order')) {
                $table->dropIndex(['sort_order']);
            }

            $drops = array_values(array_filter([
                Schema::hasColumn('hero_slides', 'eyebrow') ? 'eyebrow' : null,
                Schema::hasColumn('hero_slides', 'subtitle') ? 'subtitle' : null,
                Schema::hasColumn('hero_slides', 'cta_label') ? 'cta_label' : null,
                Schema::hasColumn('hero_slides', 'cta_url') ? 'cta_url' : null,
                Schema::hasColumn('hero_slides', 'image_path') ? 'image_path' : null,
                Schema::hasColumn('hero_slides', 'sort_order') ? 'sort_order' : null,
            ]));

            if ($drops !== []) {
                $table->dropColumn($drops);
            }
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->string('eyebrow', 120)->nullable();
            $table->text('subtitle')->nullable();
            $table->string('cta_label', 80)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
        });
    }
};
