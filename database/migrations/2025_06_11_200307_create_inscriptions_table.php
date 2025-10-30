<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->references('etudiant_id')->on('etudiants')->onDelete('cascade');
            $table->string('annee_universitaire');
            $table->string('DateInscription');
            $table->string('TypeInscription');
            $table->string('statut')->default('inscrit'); // ou 'suspendu', 'en attente', etc.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
