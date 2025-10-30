<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->unsignedBigInteger('etudiant_id')->primary();
            $table->string('matricule')->unique();
            $table->string('nom');
            $table->string('prenom');
            $table->enum('sexe', ['Homme', 'Femme']);
            $table->string('ville');
            $table->string('telephone');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['etudiant', 'admin'])->default('etudiant');
            $table->boolean('statut')->default(false);
            $table->string('niveau_etude');
            $table->timestamps();

            $table->foreign('etudiant_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
