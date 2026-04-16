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
             $table->enum('etat_restitution', ['neuf', 'abîmé', 'hors_service', 'vole'])
              ->nullable()
              ->comment('État de l\'article au moment de la restitution')
              ->after('date_attribution');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historique_attributions', function (Blueprint $table) {
                    $table->dropColumn('etat_restitution');
        });
    }
};
