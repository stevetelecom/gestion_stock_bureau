<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueAttribution extends Model
{
    protected $table = 'historique_attributions';

    protected $fillable = ['article_id', 'employe_id', 'date_attribution', 'date_retour', 'etat_restitution', 'etat_initial', 'corrected_at', 'correction_reason'];

    protected $casts = [
        'date_attribution' => 'datetime',
        'date_retour' => 'datetime',
        'corrected_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class, 'article_id');
    }

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }

    /** Durée en jours : date_attribution → date_retour (ou created_at pour les anciennes entrées sans date_retour) */
    public function getDureeAttribute(): int
    {
        $dateRetour = $this->date_retour ?? $this->created_at;
        return (int) $this->date_attribution->diffInDays($dateRetour);
    }
}