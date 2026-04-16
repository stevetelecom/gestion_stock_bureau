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
    Schema::create('attributions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('article_id')->constrained('articles')->onDelete('restrict');
        $table->foreignId('employe_id')->constrained('employes')->onDelete('restrict');
        $table->dateTime('date_attribution');
        $table->timestamps();

        // Un article ne peut avoir qu'une seule attribution active
            $table->unique('article_id');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attributions');
    }
};
