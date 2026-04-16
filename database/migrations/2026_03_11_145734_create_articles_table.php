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
    Schema::create('articles', function (Blueprint $table) {
        $table->id();
     $table->string('nom', 150);
            $table->string('identifiant', 50)->unique()
                  ->comment('Identifiant physique unique : ART-001, TEL-02…');
            $table->text('description')->nullable();
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('restrict');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
