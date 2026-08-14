<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::withCount('medicaments')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100|unique:categories,nom',
        ]);

        Categorie::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function destroy(Medicament $medicament)
{
    if (!auth()->user()->isAdmin()) {
        abort(403, 'Seul un administrateur peut supprimer un médicament.');
    }

    $medicament->delete();

    return redirect()->route('medicaments.index')
        ->with('success', 'Médicament supprimé avec succès.');
}
}