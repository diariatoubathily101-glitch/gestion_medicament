@extends('layouts.main')

@section('title', 'Tableau de bord')

@section('content')

<h2 class="mb-4"><i class="fas fa-chart-line me-2"></i>Tableau de bord</h2>

<!-- Cartes de statistiques principales -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <i class="fas fa-pills fa-2x text-primary mb-2"></i>
                <h3 class="mb-0">{{ $totalMedicaments }}</h3>
                <small class="text-muted">Médicaments</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <i class="fas fa-tags fa-2x text-secondary mb-2"></i>
                <h3 class="mb-0">{{ $totalCategories }}</h3>
                <small class="text-muted">Catégories</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <i class="fas fa-truck fa-2x text-info mb-2"></i>
                <h3 class="mb-0">{{ $totalFournisseurs }}</h3>
                <small class="text-muted">Fournisseurs</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <i class="fas fa-boxes fa-2x text-success mb-2"></i>
                <h3 class="mb-0">{{ $valeurStockTotal }}</h3>
                <small class="text-muted">Unités en stock</small>
            </div>
        </div>
    </div>
</div>

<!-- Bandeau alertes -->
@if ($stockFaibleCount > 0 || $perimeCount > 0 || $bientotPerimeCount > 0)
<div class="d-flex flex-wrap gap-2 mb-4">
    @if ($perimeCount > 0)
        <a href="{{ route('medicaments.index', ['statut' => 'perime']) }}" class="text-decoration-none flex-fill" style="min-width: 220px;">
            <div class="alert alert-danger d-flex align-items-center justify-content-between mb-0 py-2">
                <span><i class="fas fa-skull-crossbones me-2"></i>Périmés</span>
                <span class="badge bg-danger fs-6">{{ $perimeCount }}</span>
            </div>
        </a>
    @endif
    @if ($bientotPerimeCount > 0)
        <a href="{{ route('medicaments.index', ['statut' => 'bientot_perime']) }}" class="text-decoration-none flex-fill" style="min-width: 220px;">
            <div class="alert alert-warning d-flex align-items-center justify-content-between mb-0 py-2">
                <span><i class="fas fa-clock me-2"></i>Bientôt périmés (30j)</span>
                <span class="badge bg-warning text-dark fs-6">{{ $bientotPerimeCount }}</span>
            </div>
        </a>
    @endif
    @if ($stockFaibleCount > 0)
        <a href="{{ route('medicaments.index', ['statut' => 'rupture']) }}" class="text-decoration-none flex-fill" style="min-width: 220px;">
            <div class="alert alert-info d-flex align-items-center justify-content-between mb-0 py-2">
                <span><i class="fas fa-box-open me-2"></i>Stock faible (≤5)</span>
                <span class="badge bg-info text-dark fs-6">{{ $stockFaibleCount }}</span>
            </div>
        </a>
    @endif
</div>
@endif

<div class="row g-3">
    <!-- Répartition par catégorie -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-tags me-1"></i> Répartition par catégorie
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <tbody>
                        @forelse ($parCategorie as $cat)
                            <tr>
                                <td>{{ $cat->nom }}</td>
                                <td class="text-end"><span class="badge bg-secondary">{{ $cat->medicaments_count }}</span></td>
                            </tr>
                        @empty
                            <tr><td class="text-center text-muted py-3">Aucune catégorie.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Répartition par forme -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-flask me-1"></i> Répartition par forme
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <tbody>
                        @forelse ($parForme as $f)
                            <tr>
                                <td>{{ $f->forme }}</td>
                                <td class="text-end"><span class="badge bg-secondary">{{ $f->total }}</span></td>
                            </tr>
                        @empty
                            <tr><td class="text-center text-muted py-3">Aucun médicament.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Prochaines péremptions -->
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <i class="fas fa-clock me-1"></i> Prochaines péremptions
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Date de péremption</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prochesPeremption as $m)
                            <tr>
                                <td>{{ $m->nom_commercial }}</td>
                                <td>{{ $m->categorie->nom ?? '—' }}</td>
                                <td>{{ $m->date_peremption->format('d/m/Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('medicaments.show', $m) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Aucune donnée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection