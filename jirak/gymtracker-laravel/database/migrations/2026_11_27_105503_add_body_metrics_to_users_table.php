<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * FP2 – volitelná tělesná hmotnost (kg) a výška (cm) v profilu.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('body_weight', 5, 1)->nullable()->after('email');
            $table->unsignedSmallInteger('height')->nullable()->after('body_weight');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['body_weight', 'height']);
        });
    }
};
