<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('short_name', 64)->nullable();
            $table->string('code', 16)->nullable();
            $table->string('status', 32)->default('active')->index(); // active, upcoming, draft
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->longText('objectives')->nullable();
            $table->longText('workshop_equipment')->nullable();
            $table->longText('admission_requirements')->nullable();
            $table->longText('career_prospects')->nullable();
            $table->string('image_path')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
