<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::withCount('medicaments')->get();
        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:150',
            'contact'   => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:150',
        ]);

        Fournisseur::create($validated);

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur ajouté avec succès.');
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