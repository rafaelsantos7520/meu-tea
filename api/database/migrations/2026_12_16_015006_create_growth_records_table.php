<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->date('recorded_at');
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 1)->nullable();
            $table->text('notes')->nullable();
            $table->timestampsTz();

            $table->index('child_id');
            $table->index(['child_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_records');
    }
};
