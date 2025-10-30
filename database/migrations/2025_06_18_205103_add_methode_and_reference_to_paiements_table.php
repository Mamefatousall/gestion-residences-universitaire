<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMethodeAndReferenceToPaiementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::table('paiements', function (Blueprint $table) {
        if (!Schema::hasColumn('paiements', 'methode')) {
            $table->string('methode')->nullable();
        }

        if (!Schema::hasColumn('paiements', 'reference')) {
            $table->string('reference')->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('paiements', function (Blueprint $table) {
        $table->dropColumn(['methode', 'reference']);
    });
}

}
