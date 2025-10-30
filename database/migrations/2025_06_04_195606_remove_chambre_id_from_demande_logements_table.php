<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('demande_logements', function (Blueprint $table) {
            if (Schema::hasColumn('demande_logements', 'chambre_id')) {
                $table->dropForeign(['chambre_id']); // Si une contrainte existe
                $table->dropColumn('chambre_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('demande_logements', function (Blueprint $table) {
            $table->unsignedBigInteger('chambre_id')->nullable();

            $table->foreign('chambre_id')->references('id')->on('chambres')->onDelete('set null');
        });
    }
};
