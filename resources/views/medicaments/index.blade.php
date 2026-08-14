@extends('layouts.main')

@section('title', 'Liste des Médicaments')

@section('content')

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

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Stock de Médicaments</h2>
    <a href="{{ route('medicaments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Ajouter un médicament
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('medicaments.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small text-muted mb-1">Recherche</label>
                <input type="text" name="recherche" class="form-control"
                       placeholder="Nom ou molécule..." value="{{ request('recherche') }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Forme</label>
                <select name="forme" class="form-select">
                    <option value="">Toutes</option>
                    @foreach (['Comprimé', 'Sirop', 'Injection'] as $forme)
                        <option value="{{ $forme }}" @selected(request('forme') == $forme)>{{ $forme }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Statut</label>
                <select name="statut" class="form-select">
                    <option value="">Tous</option>
                    <option value="rupture" @selected(request('statut') == 'rupture')>Stock faible</option>
                    <option value="perime" @selected(request('statut') == 'perime')>Périmé</option>
                    <option value="bientot_perime" @selected(request('statut') == 'bientot_perime')>Bientôt périmé</option>
                </select>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary flex-fill" title="Filtrer">
                    <i class="fas fa-search"></i>
                </button>
                <a href="{{ route('medicaments.index') }}" class="btn btn-outline-secondary" title="Réinitialiser">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Nom commercial</th>
                        <th>Catégorie</th>
                        <th>Forme</th>
                        <th>Quantité</th>
                        <th>Péremption</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medicaments as $medicament)
                        <tr>
                            <td>{{ $medicament->nom_commercial }}</td>
                            <td>
                                @if ($medicament->categorie)
                                    <span class="badge bg-secondary">{{ $medicament->categorie->nom }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $medicament->forme }}</span>
                            </td>
                            <td>
                                @if ($medicament->quantite_stock <= 5)
                                    <span class="badge bg-danger">{{ $medicament->quantite_stock }}</span>
                                @else
                                    {{ $medicament->quantite_stock }}
                                @endif
                            </td>
                            <td>
                                @if ($medicament->date_peremption->isPast())
                                    <span class="text-danger fw-bold">{{ $medicament->date_peremption->format('d/m/Y') }}</span>
                                @else
                                    {{ $medicament->date_peremption->format('d/m/Y') }}
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('medicaments.show', $medicament) }}" class="btn btn-sm btn-outline-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('medicaments.edit', $medicament) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Supprimer"
                                        data-mdb-toggle="modal" data-mdb-target="#deleteModal{{ $medicament->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="deleteModal{{ $medicament->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Confirmer la suppression</h5>
                                        <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Voulez-vous vraiment supprimer <strong>{{ $medicament->nom_commercial }}</strong> ?
                                        Cette action est irréversible.
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Annuler</button>
                                        <form action="{{ route('medicaments.destroy', $medicament) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            @if (auth()->user()->isAdmin())
                                                <button type="button" class="btn btn-sm btn-outline-danger" title="Supprimer"
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Aucun médicament enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $medicaments->links() }}
</div>

@endsection