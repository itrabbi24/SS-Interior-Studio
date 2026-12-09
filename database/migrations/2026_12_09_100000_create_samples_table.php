<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Work samples (residential / office rooms) and material samples — client request 2026-12-09.
 * One row = one room type or material, with a cover photo and a small photo set.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('samples', function (Blueprint $t) {
            $t->id();
            $t->string('group', 20)->index(); // residential | office | material
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('cover_image')->nullable();
            $t->json('images')->nullable(); // array of stored paths
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->json('translations')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('samples');
    }
};
