<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Corriger les enregistrements existants qui ont 00:00:00 comme heure
        // Les mettre à 12:00:00 (midi) comme valeur par défaut
        DB::statement(
            "UPDATE historique_attributions 
             SET date_attribution = CONCAT(DATE(date_attribution), ' 12:00:00')
             WHERE TIME(date_attribution) = '00:00:00'"
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Pas de rollback nécessaire
    }
};
