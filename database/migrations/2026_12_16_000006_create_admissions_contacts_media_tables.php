<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('gender', 16)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('phone', 64);
            $table->string('email')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_phone', 64)->nullable();
            $table->string('previous_school')->nullable();
            $table->string('current_level', 120)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 32)->default('pending')->index(); // pending, reviewed, accepted, archived
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 64)->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('status', 32)->default('unread')->index(); // unread, read, replied, archived
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('alt_text')->nullable();
            $table->string('category', 64)->default('general')->index();
            $table->string('file_path');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('admissions');
    }
};
