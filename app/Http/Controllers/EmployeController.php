<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employe::withCount('attributions');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('nom', 'like', "%{$q}%")
                   ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $employes = $query->orderBy('nom')->paginate(15)->withQueryString();
        
        // Articles disponibles pour la modal d'attribution
        $articles = \App\Models\Article::with('categorie')
            ->whereDoesntHave('attribution')
            ->orderBy('nom')
            ->get();

        return view('employes.index', compact('employes', 'articles'));
    }

    // Gardées au cas où mais remplacées par les modals
    public function create()
    {
        return view('employes.create');
    }

    public function edit(Employe $employe)
    {
        return view('employes.edit', compact('employe'));
    }

    // -------------------------------------------------------
    // STORE — Ajouter via modal
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $request->validate([
            'nom'       => 'required|string|max:150',
            'sexe'      => 'required|in:M,F',
            'telephone' => 'nullable|string|max:30',
            'email'     => 'required|email|max:150|unique:employes,email',
        ], [
            'nom.required'   => 'Le nom complet est obligatoire.',
            'sexe.required'  => 'Veuillez sélectionner le sexe.',
            'sexe.in'        => 'La valeur du sexe est invalide.',
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email'    => 'L\'adresse e-mail n\'est pas valide.',
            'email.unique'   => 'Cette adresse e-mail est déjà utilisée.',
        ]);

        Employe::create($request->only(['nom', 'sexe', 'telephone', 'email']));

        return redirect()
            ->route('employes.index')
            ->with('success', 'Employé « ' . $request->nom . ' » ajouté avec succès.');
    }

    // -------------------------------------------------------
    // UPDATE — Modifier via modal
    // -------------------------------------------------------
    public function update(Request $request, Employe $employe)
    {
        $request->validate([
            'nom'       => 'required|string|max:150',
            'sexe'      => 'required|in:M,F',
            'telephone' => 'nullable|string|max:30',
            'email'     => 'required|email|max:150|unique:employes,email,' . $employe->id,
        ], [
            'nom.required'   => 'Le nom complet est obligatoire.',
            'sexe.required'  => 'Veuillez sélectionner le sexe.',
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email'    => 'L\'adresse e-mail n\'est pas valide.',
            'email.unique'   => 'Cette adresse e-mail est déjà utilisée par un autre employé.',
        ]);

        $employe->update($request->only(['nom', 'sexe', 'telephone', 'email']));

        return redirect()
            ->route('employes.index')
            ->with('success', 'Employé « ' . $employe->nom . ' » mis à jour.');
    }

    // -------------------------------------------------------
    // SHOW — inchangé
    // -------------------------------------------------------
    public function show(Employe $employe)
    {
        $attributions = $employe->attributions()
            ->with('article.categorie')
            ->orderBy('date_attribution', 'desc')
            ->get();

        $employe->load('historiques.article');

        return view('employes.show', compact('employe', 'attributions'));
    }

    // -------------------------------------------------------
    // DESTROY — inchangé
    // -------------------------------------------------------
    public function destroy(Employe $employe)
    {
        if ($employe->attributions()->count() > 0) {
            return redirect()
                ->route('employes.index')
                ->with('error', 'Impossible : cet employé a des articles attribués. Restituez-les d\'abord.');
        }

        $nom = $employe->nom;
        $employe->delete();

        return redirect()
            ->route('employes.index')
            ->with('success', 'Employé « ' . $nom . ' » supprimé.');
    }

    // -------------------------------------------------------
    // ARTICLES — inchangé
    // -------------------------------------------------------
    public function articles(Employe $employe)
    {
        $attributions = $employe->attributions()
            ->with('article.categorie')
            ->orderBy('date_attribution', 'desc')
            ->get();

        return view('employes.articles', compact('employe', 'attributions'));
    }
}