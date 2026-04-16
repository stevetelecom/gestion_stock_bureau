<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employe extends Model
{
    protected $table = 'employes';

    protected $fillable = ['nom', 'sexe', 'telephone', 'email'];

    /** Attributions actives de cet employé */
    public function attributions(): HasMany
    {
        return $this->hasMany(Attribution::class, 'employe_id');
    }

    /** Historique de toutes ses restitutions */
    public function historiques(): HasMany
    {
        return $this->hasMany(HistoriqueAttribution::class, 'employe_id');
    }

    /** Initiales pour l'avatar */
    public function getInitialesAttribute(): string
    {
        $mots = explode(' ', $this->nom);
        $initiales = '';
        foreach (array_slice($mots, 0, 2) as $mot) {
            $initiales .= strtoupper(mb_substr($mot, 0, 1));
        }
        return $initiales;
    }
}