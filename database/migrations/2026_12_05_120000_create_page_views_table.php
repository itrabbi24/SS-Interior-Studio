<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Built-in, privacy-friendly visitor analytics. No cookies, no raw IP stored:
// `visitor` is a daily-rotating hash of IP + browser, so a person counts once per day.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $t) {
            $t->id();
            $t->string('path', 255)->index();
            $t->string('title', 255)->nullable();
            $t->string('referrer', 120)->nullable()->index();   // host only, e.g. facebook.com
            $t->string('device', 10)->nullable();                // mobile | tablet | desktop
            $t->string('browser', 20)->nullable();
            $t->char('visitor', 40)->index();
            $t->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
