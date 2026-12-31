<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Jeden uživatel může každou rostlinu zalogovat jen jednou
    public function up(): void
    {
        Schema::table('discoveries', function (Blueprint $table) {
            $table->unique(['user_id', 'plant_spot_id']);
        });
    }

    public function down(): void
    {
        Schema::table('discoveries', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'plant_spot_id']);
        });
    }
};
