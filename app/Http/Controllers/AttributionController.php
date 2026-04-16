<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Attribution;
use App\Models\Employe;
use App\Models\HistoriqueAttribution;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttributionController extends Controller
{
    public function index(Request $request)
    {
        // Articles disponibles pour le modal
        $articles = Article::with('categorie')
            ->whereDoesntHave('attribution')
            ->orderBy('nom')
            ->get();

        $query = Attribution::with(['article.categorie', 'employe']);

        if ($request->filled('employe_id')) {
            $query->where('employe_id', $request->employe_id);
        }

        if ($request->filled('categorie_id')) {
            $query->whereHas('article', fn($q) =>
                $q->where('categorie_id', $request->categorie_id)
            );
        }

        $attributions     = $query->latest()->paginate(15)->withQueryString();
        $employes         = Employe::orderBy('nom')->get();
        $totalActives     = Attribution::count();
        $totalDisponibles = Article::whereDoesntHave('attribution')->count();
        $totalHistorique  = HistoriqueAttribution::count();

        return view('attributions.index', compact(
            'articles', 'attributions', 'employes',
            'totalActives', 'totalDisponibles', 'totalHistorique'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'employe_id' => 'required|exists:employes,id',
            'date_attribution' => 'nullable|date_format:Y-m-d',
        ], [
            'article_id.required' => 'Veuillez sélectionner un article.',
            'employe_id.required' => 'Veuillez sélectionner un employé.',
            'date_attribution.date_format' => 'Le format de la date doit être valide (YYYY-MM-DD).',
        ]);

        // Vérifier que l'article est bien disponible
        $dejaAttribue = Attribution::where('article_id', $request->article_id)->exists();

        if ($dejaAttribue) {
            return redirect()->route('attributions.index')
                ->withInput()
                ->with('error', 'Cet article est déjà attribué. Choisissez un article disponible.');
        }

        // Utiliser la date fournie ou la date actuelle
        $dateAttribution = $request->filled('date_attribution') 
            ? Carbon::createFromFormat('Y-m-d', $request->date_attribution)->startOfDay()
            : now();

        Attribution::create([
            'article_id'       => $request->article_id,
            'employe_id'       => $request->employe_id,
            'date_attribution' => $dateAttribution,
        ]);

        return redirect()->route('attributions.index')
            ->with('success', 'Article attribué avec succès.');
    }

    /**
     * Modifier une attribution (date et employé)
     * Uniquement possible dans l'heure suivant la création
     */
    public function update(Request $request, Attribution $attribution)
    {
        // Vérifier que l'attribution a moins de 1h
        $createdAt = $attribution->created_at;
        $now = now();
        $diffInSeconds = $now->diffInSeconds($createdAt);
        
        if ($diffInSeconds > 3600) { // 1 heure = 3600 secondes
            return redirect()->route('attributions.index')
                ->with('error', 'Vous ne pouvez plus modifier cette attribution (délai de 1h dépassé).');
        }

        $request->validate([
            'date_attribution' => 'required|date_format:Y-m-d',
            'employe_id'       => 'required|exists:employes,id',
        ], [
            'date_attribution.required'    => 'La date d\'attribution est requise.',
            'date_attribution.date_format' => 'Le format de la date doit être valide (YYYY-MM-DD).',
            'employe_id.required'          => 'Veuillez sélectionner un employé.',
            'employe_id.exists'            => 'L\'employé sélectionné n\'existe pas.',
        ]);

        // Convertir la date en timestamp de début de jour
        $dateAttribution = Carbon::createFromFormat('Y-m-d', $request->date_attribution)->startOfDay();

        $attribution->update([
            'date_attribution' => $dateAttribution,
            'employe_id'       => $request->employe_id,
        ]);

        return redirect()->route('attributions.index')
            ->with('success', 'Attribution modifiée avec succès.');
    }

    /**
     * Restituer un article :
     * 1. Lire la ligne dans attributions
     * 2. INSERT dans historique_attributions avec l'état de restitution
     * 3. DELETE la ligne dans attributions
     */
    public function restituer(Request $request, Attribution $attribution)
    {
        $request->validate([
            'etat_restitution' => 'required|in:neuf,abîmé,hors_service,vole',
            'date_retour' => 'required|date_format:Y-m-d',
        ], [
            'etat_restitution.required' => 'Veuillez sélectionner l\'état de restitution.',
            'etat_restitution.in'       => 'État de restitution invalide.',
            'date_retour.required'      => 'Veuillez sélectionner la date de retour.',
            'date_retour.date_format'   => 'Le format de la date doit être valide (YYYY-MM-DD).',
        ]);

        DB::transaction(function () use ($request, $attribution) {
            // Capturer l'état initial de l'article AVANT la mise à jour
            $etatInitial = $attribution->article->etat;

            // Mettre à jour l'état de l'article selon l'état de restitution
            $attribution->article->update([
                'etat' => $request->etat_restitution,
            ]);

            // Convertir la date de retour en timestamp de début de jour
            $dateRetour = Carbon::createFromFormat('Y-m-d', $request->date_retour)->startOfDay();

            // Archiver dans l'historique avec l'état initial, l'état final et la date de retour
            HistoriqueAttribution::create([
                'article_id'       => $attribution->article_id,
                'employe_id'       => $attribution->employe_id,
                'date_attribution' => $attribution->date_attribution,
                'date_retour'      => $dateRetour,
                'etat_initial'     => $etatInitial,
                'etat_restitution' => $request->etat_restitution,
            ]);

            // Supprimer l'attribution active
            $attribution->delete();
        });

        return redirect()->route('attributions.index')
            ->with('success', 'Article restitué et archivé dans l\'historique.');
    }
}