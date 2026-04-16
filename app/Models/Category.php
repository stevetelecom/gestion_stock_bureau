<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = ['code', 'libelle', 'seuil', 'icone'];

    /** Tous les articles de cette catégorie */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'categorie_id');
    }

    /**
     * Nombre d'articles disponibles dans cette catégorie
     * (= articles dont l'id n'est PAS dans la table attributions)
     */
    public function articlesDisponiblesCount(): int
    {
        return $this->articles()
            ->whereDoesntHave('attribution')
            ->count();
    }

    /** Vrai si le stock est en alerte (disponibles <= seuil) */
    public function estEnAlerte(): bool
    {
        return $this->articlesDisponiblesCount() <= $this->seuil;
    }
}