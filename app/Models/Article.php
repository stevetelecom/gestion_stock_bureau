<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    protected $fillable = ['nom', 'identifiant', 'description', 'categorie_id', 'etat'];
    const ETATS = ['neuf', 'abîmé', 'hors_service', 'vole'];
    /** Catégorie de l'article */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }

    /**
     * Attribution active (relation HasOne)
     * Si NULL → article disponible
     * Si NOT NULL → article indisponible
     */
    public function attribution(): HasOne
    {
        return $this->hasOne(Attribution::class, 'article_id');
    }

    /** Tout l'historique des restitutions de cet article */
    public function historiques(): HasMany
    {

        return $this->hasMany(HistoriqueAttribution::class, 'article_id');
    }

    /** Accesseur : vrai si l'article est disponible */
    public function getEstDisponibleAttribute(): bool
    {
        return $this->attribution === null;
    }
}