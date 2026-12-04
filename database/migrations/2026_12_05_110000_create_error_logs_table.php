<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Every reported server error is stored here with a short reference shown on the error page,
// so a visitor can quote "Ref: ABC123" and the admin finds it in Admin -> Error log.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('error_logs', function (Blueprint $t) {
            $t->id();
            $t->string('ref', 12)->index();
            $t->unsignedSmallInteger('status')->default(500)->index();
            $t->string('type');
            $t->text('message')->nullable();
            $t->string('file')->nullable();
            $t->unsignedInteger('line')->nullable();
            $t->string('method', 10)->nullable();
            $t->text('url')->nullable();
            $t->string('ip', 45)->nullable();
            $t->foreignId('user_id')->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('trace')->nullable();
            $t->boolean('resolved')->default(false)->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('error_logs');
    }
};
