<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Employe;
use App\Models\HistoriqueAttribution;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index(Request $request)
    {
        $query = HistoriqueAttribution::with(['article.categorie', 'employe'])
            ->latest();

        // Filtres
        if ($request->filled('article_id')) {
            $query->where('article_id', $request->article_id);
        }

        if ($request->filled('employe_id')) {
            $query->where('employe_id', $request->employe_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->whereHas('article', fn($qb) =>
                $qb->where('nom', 'like', "%{$q}%")
                   ->orWhere('identifiant', 'like', "%{$q}%")
            )->orWhereHas('employe', fn($qb) =>
                $qb->where('nom', 'like', "%{$q}%")
            );
        }

        $historique = $query->paginate(20)->withQueryString();
        $articles   = Article::orderBy('nom')->get();
        $employes   = Employe::orderBy('nom')->get();
        $total      = HistoriqueAttribution::count();

        return view('historique.index', compact('historique', 'articles', 'employes', 'total'));
    }
}