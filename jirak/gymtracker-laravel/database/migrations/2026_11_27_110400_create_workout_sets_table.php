<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * FP10 – série cviku v tréninku: váha (kg) a počet opakování.
     * Váha 0 = cvik s vlastní vahou (např. shyby).
     */
    public function up(): void
    {
        Schema::create('workout_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workout_exercise_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(1);
            $table->decimal('weight', 6, 2);
            $table->unsignedSmallInteger('reps');
            $table->timestamps();

            $table->index(['workout_exercise_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_sets');
    }
};
