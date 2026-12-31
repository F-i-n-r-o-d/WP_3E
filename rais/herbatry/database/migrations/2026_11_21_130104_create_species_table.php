<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('species', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('gbif_key')->unique(); // Unikátní ID druhu v GBIF
        $table->string('scientific_name');                // Vědecký (latinský) název
        $table->string('common_name')->nullable();        // Běžný anglický název (pokud existuje)
        $table->string('family')->nullable();             // Čeleď (např. Rosaceae)
        $table->string('genus')->nullable();              // Rod (např. Rosa)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('species');
    }
};
