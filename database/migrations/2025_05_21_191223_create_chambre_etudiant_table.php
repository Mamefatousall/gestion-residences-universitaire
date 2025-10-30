<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chambre_etudiant', function (Blueprint $table) {
            $table->id('chambre_etudiant_id');
            $table->foreignId('chambre_id')->references('chambre_id')->on('chambres')->onDelete('cascade');
            $table->foreignId('etudiant_id')->references('etudiant_id')->on('etudiants')->onDelete('cascade');
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chambre_etudiant');
    }
};
