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
        Schema::create('historique_attributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('articles')->onDelete('restrict');
            $table->foreignId('employe_id')->constrained('employes')->onDelete('restrict');
            $table->dateTime('date_attribution')
                  ->comment('Date d\'attribution d\'origine — copiée depuis attributions');
            // created_at = date de restitution (automatique Laravel)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historique_attributions');
    }
};
