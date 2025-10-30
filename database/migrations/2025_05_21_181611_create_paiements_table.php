<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->string('methode')->nullable();              // Ajoute d'abord "methode"
            $table->string('reference')->nullable();            // Ensuite "reference" SANS after()
        });
    }

    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropColumn(['methode', 'reference']);
        });
    }
};
