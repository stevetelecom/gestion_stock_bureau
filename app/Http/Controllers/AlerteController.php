<?php

namespace App\Http\Controllers;

use App\Models\Category;

class AlerteController extends Controller
{
    public function index()
    {
        // Charger toutes les catégories avec leurs articles et attributions
        $categories = Category::with('articles.attribution')
            ->orderBy('libelle')
            ->get()
            ->map(function ($cat) {
                $total    = $cat->articles->count();
                $dispo    = $cat->articlesDisponiblesCount();
                $enAlerte = $dispo <= $cat->seuil;
                $pct      = $total > 0 ? round(($dispo / $total) * 100) : 0;

                return [
                    'id'       => $cat->id,
                    'code'     => $cat->code,
                    'libelle'  => $cat->libelle,
                    'icone'    => $cat->icone,
                    'seuil'    => $cat->seuil,
                    'total'    => $total,
                    'dispo'    => $dispo,
                    'enAlerte' => $enAlerte,
                    'pct'      => $pct,
                    'niveau'   => $dispo === 0 ? 'critique'
                               : ($enAlerte ? 'alerte' : 'normal'),
                ];
            })
            ->sortBy(fn($c) => $c['dispo']); // celles en alerte d'abord

        $totalAlertes = $categories->where('enAlerte', true)->count();

        return view('alertes.index', compact('categories', 'totalAlertes'));
    }
}