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
            $table->timestamp('corrected_at')->nullable()->comment('Quand la donnée a été corrigée');
            $table->string('correction_reason')->nullable()->comment('Raison de la correction');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historique_attributions', function (Blueprint $table) {
            $table->dropColumn(['corrected_at', 'correction_reason']);
        });
    }
};
