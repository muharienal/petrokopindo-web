<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->string('key', 100)->primary();
            $t->longText('value')->nullable();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('type', 20)->default('page')->index(); // page, service, solution, product
            $t->string('template', 30)->nullable();           // halaman dengan fungsi khusus
            $t->string('path', 191)->unique();
            $t->string('title');
            $t->text('summary')->nullable();
            $t->string('icon', 50)->nullable();
            $t->string('hero_image')->nullable();
            $t->string('card_image')->nullable();
            $t->json('sections')->nullable();
            $t->json('data')->nullable();
            $t->json('cta')->nullable();
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 320)->nullable();
            $t->boolean('is_published')->default(true)->index();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('slug', 120)->unique();
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->string('slug', 191)->unique();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('image')->nullable();
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 320)->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->unsignedBigInteger('views')->default(0);
            $t->timestamps();
            $t->index(['is_published', 'published_at']);
        });

        Schema::create('category_post', function (Blueprint $t) {
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->foreignId('post_id')->constrained()->cascadeOnDelete();
            $t->primary(['category_id', 'post_id']);
        });

        Schema::create('documents', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('category', 50)->default('Dokumen');
            $t->string('file');
            $t->string('image')->nullable();
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->unsignedBigInteger('downloads')->default(0);
            $t->timestamps();
        });

        Schema::create('clients', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('logo');
            $t->string('url')->nullable();
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('vacancies', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug', 191)->unique();
            $t->string('department')->nullable();
            $t->string('location')->nullable();
            $t->string('type', 40)->default('Penuh waktu');
            $t->text('summary')->nullable();
            $t->longText('body')->nullable();
            $t->date('deadline')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('vacancy_id')->nullable()->constrained()->nullOnDelete();
            $t->string('position');
            $t->string('name');
            $t->string('email');
            $t->string('phone', 30);
            $t->text('message')->nullable();
            $t->string('cv');
            $t->string('status', 20)->default('baru');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 20)->default('pesan'); // pesan, penawaran
            $t->string('name');
            $t->string('company')->nullable();
            $t->string('email')->nullable();
            $t->string('phone', 30);
            $t->string('service')->nullable();
            $t->string('location')->nullable();
            $t->string('schedule')->nullable();
            $t->text('message');
            $t->string('status', 20)->default('baru')->index();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('wbs_reports', function (Blueprint $t) {
            $t->id();
            $t->string('code_hash', 64)->unique(); // kode lacak hanya disimpan sebagai hash
            $t->string('category');
            $t->text('what');
            $t->text('who');
            $t->text('when');
            $t->text('where');
            $t->text('why')->nullable();
            $t->text('how');
            $t->text('reporter')->nullable();
            $t->text('contact')->nullable();
            $t->json('files')->nullable();
            $t->string('status', 20)->default('diterima');
            $t->text('response')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $t->string('label');
            $t->string('url');
            $t->string('description')->nullable();
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from', 191)->unique();
            $t->string('to');
            $t->unsignedBigInteger('hits')->default(0);
            $t->timestamps();
        });

        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->string('path', 191)->unique();
            $t->string('alt')->nullable();
            $t->unsignedInteger('width')->nullable();
            $t->unsignedInteger('height')->nullable();
            $t->unsignedBigInteger('size')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['media', 'redirects', 'menu_items', 'wbs_reports', 'inquiries', 'job_applications', 'vacancies', 'clients', 'documents', 'category_post', 'posts', 'categories', 'pages', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
