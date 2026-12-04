<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pyramid / hierarchy team template: level 1 = top row. Null = use the department's position.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $t) {
            $t->unsignedTinyInteger('level')->nullable()->after('team_department_id');
        });
    }

    public function down(): void
    {
        Schema::table('team_members', fn (Blueprint $t) => $t->dropColumn('level'));
    }
};
