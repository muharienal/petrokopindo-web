<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assistant_topics', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('keywords');
            $t->text('answer');
            $t->string('link_label')->nullable();
            $t->string('link_url')->nullable();
            $t->string('action', 20)->default('jawab');
            $t->text('suggestions')->nullable();
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('assistant_questions', function (Blueprint $t) {
            $t->id();
            $t->string('fingerprint', 40)->unique();
            $t->string('question', 300);
            $t->unsignedInteger('hits')->default(1);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assistant_questions');
        Schema::dropIfExists('assistant_topics');
    }
};
