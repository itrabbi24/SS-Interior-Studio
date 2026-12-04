<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * All CMS content tables for SS Interior Studio v2.
 * Every public entity has slug + SEO fields + ordering + visibility toggle so the client can manage it from the admin panel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->json('value')->nullable();
            $t->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $t) {
            $t->id();
            $t->string('eyebrow')->nullable();
            $t->string('title');
            $t->text('subtitle')->nullable();
            $t->string('image')->nullable();
            $t->string('button_text')->nullable();
            $t->string('button_link')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('icon')->nullable();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('image')->nullable();
            $t->json('features')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->string('meta_title')->nullable();
            $t->text('meta_description')->nullable();
            $t->timestamps();
        });

        Schema::create('project_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('client')->nullable();
            $t->string('location')->nullable();
            $t->string('area')->nullable();
            $t->string('architect')->nullable();
            $t->date('completed_at')->nullable();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('cover_image')->nullable();
            $t->string('gallery_layout')->default('masonry'); // masonry | grid | carousel
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->unsignedInteger('legacy_id')->nullable()->index();
            $t->string('meta_title')->nullable();
            $t->text('meta_description')->nullable();
            $t->timestamps();
        });

        Schema::create('project_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->string('caption')->nullable();
            $t->unsignedInteger('width')->nullable();
            $t->unsignedInteger('height')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('team_departments', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('team_members', function (Blueprint $t) {
            $t->id();
            $t->foreignId('team_department_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('designation')->nullable();
            $t->text('bio')->nullable();
            $t->json('qualifications')->nullable();
            $t->string('photo')->nullable();
            $t->json('socials')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('post_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('post_category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('cover_image')->nullable();
            $t->json('tags')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->string('meta_title')->nullable();
            $t->text('meta_description')->nullable();
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('role')->nullable();
            $t->text('quote');
            $t->string('avatar')->nullable();
            $t->unsignedTinyInteger('rating')->default(5);
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->string('service')->nullable();
            $t->string('subject')->nullable();
            $t->text('message');
            $t->string('ip')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contact_messages', 'testimonials', 'posts', 'post_categories', 'team_members', 'team_departments',
            'project_images', 'projects', 'project_categories', 'services', 'hero_slides', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
