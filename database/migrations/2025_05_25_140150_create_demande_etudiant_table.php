<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('demande_etudiant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->references('etudiant_id')->on('etudiants')->onDelete('cascade');
            $table->foreignId('demande_logement_id')->references('demande_logement_id')->on('demande_logements')->onDelete('cascade');
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_etudiant');
    }
};
