<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reclamations', function (Blueprint $table) {
            $table->id('reclamation_id');
            $table->text('description');
            $table->enum('status', ['non_traitée', 'en_cours', 'résolue'])->default('non_traitée');
            $table->foreignId('etudiant_id')->references('etudiant_id')->on('etudiants')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};
