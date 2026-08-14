@extends('layouts.main')

@section('title', 'Détail du Médicament')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <i class="fas fa-pills me-1"></i> {{ $medicament->nom_commercial }}
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    
                    <dt class="col-sm-4">Forme</dt>
                    <dd class="col-sm-8"><span class="badge bg-info text-dark">{{ $medicament->forme }}</span></dd>

                    <dt class="col-sm-4">Quantité en stock</dt>
                    <dd class="col-sm-8">{{ $medicament->quantite_stock }}</dd>

                    <dt class="col-sm-4">Date de péremption</dt>
                    <dd class="col-sm-8">{{ $medicament->date_peremption->format('d/m/Y') }}</dd>

                    <dt class="col-sm-4">Catégorie</dt>
                    <dd class="col-sm-8">
                        @if ($medicament->categorie)
                            <span class="badge bg-secondary">{{ $medicament->categorie->nom }}</span>
                        @else
                            Non catégorisé
                        @endif
                    </dd>

                    <dt class="col-sm-4">Fournisseur</dt>
                    <dd class="col-sm-8">{{ $medicament->fournisseur->nom ?? 'Non renseigné' }}</dd>
                </dl>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('medicaments.index') }}" class="btn btn-secondary">Retour</a>
                <a href="{{ route('medicaments.edit', $medicament) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Modifier
                </a>
            </div>
        </div>
    </div>
</div>

@endsection