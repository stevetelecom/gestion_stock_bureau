<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Attribution;
use App\Models\Category;
use App\Models\HistoriqueAttribution;

class DashboardController extends Controller
{
    public function index()
    {
        // Totaux
        $totalArticles      = Article::count();
        $totalDisponibles   = Article::whereDoesntHave('attribution')->count();
        $totalAttributions  = Attribution::count();

        // Catégories en alerte
        $categories = Category::with('articles.attribution')->get();
        $totalAlertes = $categories->filter(fn($c) => $c->estEnAlerte())->count();

        // Données pour le graphique donut — articles par catégorie
        $parCategorie = $categories->map(function ($cat) {
            $dispo = $cat->articlesDisponiblesCount();
            $total = $cat->articles->count();
            return [
                'libelle'     => $cat->libelle,
                'code'        => $cat->code,
                'total'       => $total,
                'disponibles' => $dispo,
            ];
        })->filter(fn($c) => $c['total'] > 0)->values();

        // 5 dernières attributions pour la timeline
        $dernieresAttributions = Attribution::with(['article.categorie', 'employe'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalArticles',
            'totalDisponibles',
            'totalAttributions',
            'totalAlertes',
            'parCategorie',
            'dernieresAttributions',
            'categories'
        ));
    }
}