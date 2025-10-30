<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContenuToDemandeLogementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::table('demande_logements', function (Blueprint $table) {
        $table->text('contenu')->nullable()->after('objet_demande');
    });
}

public function down(): void
{
    Schema::table('demande_logements', function (Blueprint $table) {
        $table->dropColumn('contenu');
    });
}

}
