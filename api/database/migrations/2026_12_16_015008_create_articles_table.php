<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('topic', 30);
            $table->string('title');
            $table->text('summary');
            $table->text('body')->nullable();
            $table->json('key_points');
            $table->unsignedSmallInteger('read_time_minutes')->default(3);
            $table->string('icon', 50)->default('auto_stories');
            $table->boolean('is_featured')->default(false);
            $table->timestampTz('published_at')->nullable();
            $table->timestampsTz();

            $table->index(['topic', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
