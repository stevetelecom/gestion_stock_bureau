<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['categorie', 'attribution.employe']);

        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        if ($request->filled('disponibilite')) {
            if ($request->disponibilite === 'disponible') {
                $query->whereDoesntHave('attribution');
            } elseif ($request->disponibilite === 'attribue') {
                $query->whereHas('attribution');
            }
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('nom', 'like', "%{$q}%")
                   ->orWhere('identifiant', 'like', "%{$q}%");
            });
        }

        $articles   = $query->orderBy('nom')->paginate(15)->withQueryString();
        $categories = Category::orderBy('code')->get();

        return view('articles.index', compact('articles', 'categories'));
    }

    // -------------------------------------------------------
    // Ces 2 méthodes ne sont plus utilisées (remplacées par
    // les modals), mais on les garde au cas où.
    // -------------------------------------------------------
    public function create()
    {
        $categories = Category::orderBy('code')->get();
        return view('articles.create', compact('categories'));
    }

    public function edit(Article $article)
    {
        $categories = Category::orderBy('code')->get();
        return view('articles.edit', compact('article', 'categories'));
    }

    // -------------------------------------------------------
    // STORE — Ajouter via modal
    // -------------------------------------------------------
    public function store(Request $request)
    {
        // 🔴 Si la validation échoue, Laravel redirige automatiquement
        // vers la page précédente avec les erreurs ET les anciennes valeurs.
        // Le champ caché "_modal=ajout" dans le formulaire permet à la vue
        // Blade de savoir qu'il faut rouvrir le modal Ajouter.
        $request->validate([
            'nom'          => 'required|string|max:150',
            'identifiant'  => 'required|string|max:50|unique:articles,identifiant',
            'description'  => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'etat'         => 'required|in:' . implode(',', Article::ETATS),
        ], [
            'nom.required'          => 'Le nom de l\'article est obligatoire.',
            'identifiant.required'  => 'L\'identifiant est obligatoire.',
            'identifiant.unique'    => 'Cet identifiant est déjà utilisé.',
            'categorie_id.required' => 'Veuillez choisir une catégorie.',
            'categorie_id.exists'   => 'Catégorie invalide.',
            'etat.required'         => 'L\'état de l\'article est obligatoire.',
            'etat.in'              => 'L\'état de l\'article doit être l\'un des suivants : ' . implode(', ', Article::ETATS) . '.',
        ]);

        // ✅ Validation OK → on crée l'article
        Article::create($request->only(['nom', 'identifiant', 'description', 'categorie_id', 'etat']));

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article « ' . $request->nom . ' » ajouté avec succès.');
    }

    // -------------------------------------------------------
    // UPDATE — Modifier via modal
    // -------------------------------------------------------
    public function update(Request $request, Article $article)
    {
        // La règle unique ignore l'article en cours de modification
        // grâce au ",{$article->id}" → sinon il se comparerait à lui-même
        $request->validate([
            'nom'          => 'required|string|max:150',
            'identifiant'  => 'required|string|max:50|unique:articles,identifiant,' . $article->id,
            'description'  => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'etat'         => 'required|in:' . implode(',', Article::ETATS),
        ], [
            'nom.required'          => 'Le nom de l\'article est obligatoire.',
            'identifiant.required'  => 'L\'identifiant est obligatoire.',
            'identifiant.unique'    => 'Cet identifiant est déjà utilisé par un autre article.',
            'categorie_id.required' => 'Veuillez choisir une catégorie.',
            'etat.required'         => 'L\'état de l\'article est obligatoire.',
            'etat.in'              => 'L\'état de l\'article doit être l\'un des suivants : ' . implode(', ', Article::ETATS) . '.',
        ]);

        // ✅ Validation OK → on met à jour
        $article->update($request->only(['nom', 'identifiant', 'description', 'categorie_id', 'etat']));

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article « ' . $article->nom . ' » mis à jour.');
    }

    // -------------------------------------------------------
    // SHOW — Détail d'un article (inchangé)
    // -------------------------------------------------------
    public function show(Article $article)
    {
        $article->load(['categorie', 'attribution.employe', 'historiques']);
        return view('articles.show', compact('article'));
    }

    // -------------------------------------------------------
    // DESTROY — Supprimer (inchangé)
    // -------------------------------------------------------
    public function destroy(Article $article)
    {
        if ($article->attribution !== null) {
            return redirect()
                ->route('articles.index')
                ->with('error', 'Impossible : cet article est actuellement attribué à '
                    . $article->attribution->employe->nom . '.');
        }

        $nom = $article->nom;
        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article « ' . $nom . ' » supprimé.');
    }
}