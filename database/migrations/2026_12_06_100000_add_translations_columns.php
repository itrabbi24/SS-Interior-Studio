<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * EN/BN localisation: each content table gets a `translations` JSON column shaped
 * {"bn": {"title": "...", "body": "..."}}. English stays in the normal columns; an empty
 * Bangla value falls back to English (see App\Models\Concerns\HasTranslations).
 */
return new class extends Migration
{
    private array $tables = ['hero_slides', 'services', 'project_categories', 'projects', 'team_departments',
        'team_members', 'post_categories', 'posts', 'testimonials'];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->json('translations')->nullable());
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn('translations'));
        }
    }
};
