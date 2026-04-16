<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('articles')
            ->with('articles.attribution')
            ->orderBy('code')
            ->get()
            ->map(function ($cat) {
                $cat->disponibles = $cat->articlesDisponiblesCount();
                return $cat;
            });

        return view('categories.index', compact('categories'));
    }

    // Gardées au cas où mais remplacées par les modals
    public function create()
    {
        return view('categories.create');
    }

    public function edit(Category $categorie)
    {
        return view('categories.edit', compact('categorie'));
    }

    // -------------------------------------------------------
    // STORE — Ajouter via modal
    // -------------------------------------------------------
    public function store(Request $request)
    {
        $request->validate([
            'code'    => 'required|string|max:20|unique:categories,code',
            'libelle' => 'required|string|max:100',
            'seuil'   => 'required|integer|min:0',
        ], [
            'code.required'    => 'Le code est obligatoire.',
            'code.unique'      => 'Ce code est déjà utilisé par une autre catégorie.',
            'code.max'         => 'Le code ne peut pas dépasser 20 caractères.',
            'libelle.required' => 'Le libellé est obligatoire.',
            'seuil.required'   => 'Le seuil est obligatoire.',
            'seuil.min'        => 'Le seuil doit être supérieur ou égal à 0.',
        ]);

        Category::create($request->only(['code', 'libelle', 'seuil']));

        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégorie « ' . strtoupper($request->code) . ' » créée avec succès.');
    }

    // -------------------------------------------------------
    // UPDATE — Modifier via modal
    // -------------------------------------------------------
    public function update(Request $request, Category $categorie)
    {
        $request->validate([
            'code'    => 'required|string|max:20|unique:categories,code,' . $categorie->id,
            'libelle' => 'required|string|max:100',
            'seuil'   => 'required|integer|min:0',
        ], [
            'code.required'    => 'Le code est obligatoire.',
            'code.unique'      => 'Ce code est déjà utilisé par une autre catégorie.',
            'libelle.required' => 'Le libellé est obligatoire.',
            'seuil.min'        => 'Le seuil doit être supérieur ou égal à 0.',
        ]);

        $categorie->update($request->only(['code', 'libelle', 'seuil']));

        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégorie « ' . strtoupper($categorie->code) . ' » mise à jour.');
    }

    // -------------------------------------------------------
    // DESTROY — inchangé
    // -------------------------------------------------------
    public function destroy(Category $categorie)
    {
        if ($categorie->articles()->count() > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Impossible : des articles sont rattachés à cette catégorie.');
        }

        $code = $categorie->code;
        $categorie->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégorie « ' . $code . ' » supprimée.');
    }
}