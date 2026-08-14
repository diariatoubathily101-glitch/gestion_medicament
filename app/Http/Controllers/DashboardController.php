<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Models\Categorie;
use App\Models\Fournisseur;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMedicaments = Medicament::count();
        $totalCategories = Categorie::count();
        $totalFournisseurs = Fournisseur::count();
        $valeurStockTotal = Medicament::sum('quantite_stock');

        $stockFaibleCount = Medicament::where('quantite_stock', '<=', 5)->count();
        $perimeCount = Medicament::where('date_peremption', '<', now())->count();
        $bientotPerimeCount = Medicament::whereBetween('date_peremption', [now(), now()->addDays(30)])->count();

        // Répartition des médicaments par catégorie (pour un graphique ou une liste)
        $parCategorie = Categorie::withCount('medicaments')
            ->orderByDesc('medicaments_count')
            ->get();

        // Répartition par forme
        $parForme = Medicament::selectRaw('forme, count(*) as total')
            ->groupBy('forme')
            ->get();

        // Les 5 médicaments les plus proches de la péremption
        $prochesPeremption = Medicament::where('date_peremption', '>=', now())
            ->orderBy('date_peremption')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMedicaments', 'totalCategories', 'totalFournisseurs', 'valeurStockTotal',
            'stockFaibleCount', 'perimeCount', 'bientotPerimeCount',
            'parCategorie', 'parForme', 'prochesPeremption'
        ));
    }
}