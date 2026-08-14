<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Models\Fournisseur;

class MedicamentController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicament::query();

        if ($request->filled('recherche')) {
    $recherche = $request->recherche;
    $query->where(function ($q) use ($recherche) {
        $q->where('nom_commercial', 'like', "%{$recherche}%")
          ->orWhereHas('categorie', function ($q2) use ($recherche) {
              $q2->where('nom', 'like', "%{$recherche}%");
          });
    });

        }

        if ($request->filled('forme')) {
            $query->where('forme', $request->forme);
        }

        if ($request->filled('statut')) {
            if ($request->statut === 'rupture') {
                $query->where('quantite_stock', '<=', 5);
            } elseif ($request->statut === 'perime') {
                $query->where('date_peremption', '<', now());
            } elseif ($request->statut === 'bientot_perime') {
                $query->whereBetween('date_peremption', [now(), now()->addDays(30)]);
            }
        }

        $medicaments = $query->latest()->paginate(10)->withQueryString();

        $stockFaibleCount = Medicament::where('quantite_stock', '<=', 5)->count();
        $perimeCount = Medicament::where('date_peremption', '<', now())->count();
        $bientotPerimeCount = Medicament::whereBetween('date_peremption', [now(), now()->addDays(30)])->count();

        return view('medicaments.index', compact(
            'medicaments', 'stockFaibleCount', 'perimeCount', 'bientotPerimeCount'
        ));
    }

    public function create()
{
    $categories = Categorie::all();
    $fournisseurs = Fournisseur::all();
    return view('medicaments.create', compact('categories', 'fournisseurs'));
}

    public function store(Request $request)
{
    $validated = $request->validate([
    'nom_commercial'    => 'required|string|max:150',
    'categorie_id'      => 'required|exists:categories,id',
    'forme'             => 'required|in:Comprimé,Sirop,Injection',
    'quantite_stock'    => 'required|integer|min:0',
    'date_peremption'   => 'required|date',
    'fournisseur_id'    => 'nullable|exists:fournisseurs,id',
]);

        Medicament::create($validated);

        return redirect()->route('medicaments.index')
            ->with('success', 'Médicament ajouté avec succès.');
    }

    public function show(Medicament $medicament)
    {
        return view('medicaments.show', compact('medicament'));
    }

    public function edit(Medicament $medicament)
{
    $categories = Categorie::all();
    $fournisseurs = Fournisseur::all();
    return view('medicaments.edit', compact('medicament', 'categories', 'fournisseurs'));
}

    public function update(Request $request, Medicament $medicament)
    {
        $validated = $request->validate([
            'nom_commercial'    => 'required|string|max:150',
            'forme'             => 'required|in:Comprimé,Sirop,Injection',
            'quantite_stock'    => 'required|integer|min:0',
            'date_peremption'   => 'required|date',
            'categorie_id'      => 'nullable|exists:categories,id',
            'fournisseur_id'    => 'nullable|exists:fournisseurs,id',
        ]);

        $medicament->update($validated);

        return redirect()->route('medicaments.index')
            ->with('success', 'Médicament mis à jour avec succès.');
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
