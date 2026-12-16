<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->string('category', 20);
            $table->string('title');
            $table->boolean('is_recurring')->default(false);
            $table->unsignedTinyInteger('day_of_week')->nullable();
            $table->date('date')->nullable();
            $table->date('ends_on')->nullable();
            $table->string('time', 5);
            $table->unsignedSmallInteger('reminder_minutes')->default(30);
            $table->string('location_or_professional')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletesTz();
            $table->timestampsTz();

            $table->index('child_id');
            $table->index(['child_id', 'is_recurring', 'day_of_week']);
            $table->index(['child_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
