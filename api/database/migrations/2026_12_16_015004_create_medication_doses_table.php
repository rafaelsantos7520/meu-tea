<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medication_doses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medication_id')->constrained('medications')->cascadeOnDelete();
            $table->date('dose_date');
            $table->timestampTz('taken_at');
            $table->timestampsTz();

            $table->index('medication_id');
            $table->unique(['medication_id', 'dose_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medication_doses');
    }
};
