<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('historique_attributions', function (Blueprint $table) {
            $table->enum('etat_initial', ['neuf', 'abîmé', 'hors_service', 'vole'])
                  ->nullable()
                  ->comment('État initial de l\'article avant attribution')
                  ->after('etat_restitution');
            $table->dateTime('date_retour')
                  ->nullable()
                  ->comment('Date de retour éditable par l\'administrateur')
                  ->after('date_attribution');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historique_attributions', function (Blueprint $table) {
            $table->dropColumn(['etat_initial', 'date_retour']);
        });
    }
};
