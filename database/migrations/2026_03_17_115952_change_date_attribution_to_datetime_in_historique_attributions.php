<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Doctrine\DBAL\Types\Type;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Enregistrer le type personnalisé s'il n'existe pas
        if (!Type::hasType('datetime')) {
            Type::addType('datetime', \Doctrine\DBAL\Types\DateTimeType::class);
        }

        Schema::table('historique_attributions', function (Blueprint $table) {
            // Changer date_attribution de DATE à DATETIME
            $table->dateTime('date_attribution')->change()->comment('Date d\'attribution d\'origine — copiée depuis attributions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historique_attributions', function (Blueprint $table) {
            $table->date('date_attribution')->change();
        });
    }
};
