@extends('layouts.main')

@section('title', 'Modifier un Médicament')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <i class="fas fa-edit me-1"></i> Modifier {{ $medicament->nom_commercial }}
            </div>
            <div class="card-body">
                <form action="{{ route('medicaments.update', $medicament) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('medicaments._form')

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('medicaments.index') }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i> Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection