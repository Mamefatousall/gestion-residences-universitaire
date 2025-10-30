<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('demande_logements', function (Blueprint $table) {
            $table->id('demande_logement_id'); 
            $table->date('date_soumission');
            $table->enum('statut', ['en_attente', 'accepte', 'refuse'])->default('en_attente');

            $table->foreignId('etudiant_id')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('chambre_id'); 
            $table->foreign('chambre_id')->references('chambre_id')->on('chambres')->onDelete('cascade');

            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_logements');
    }
};
