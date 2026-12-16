<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->string('name');
            $table->string('dosage')->nullable();
            $table->string('scheduled_time', 5);
            $table->boolean('is_continuous')->default(true);
            $table->text('instructions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();

            $table->index('child_id');
            $table->index(['child_id', 'is_active', 'scheduled_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medications');
    }
};
