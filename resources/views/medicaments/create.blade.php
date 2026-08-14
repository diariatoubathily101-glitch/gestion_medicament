@extends('layouts.main')

@section('title', 'Ajouter un Médicament')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-plus me-1"></i> Ajouter un médicament
            </div>
            <div class="card-body">
                <form action="{{ route('medicaments.store') }}" method="POST">
                    @csrf
                    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                    @include('medicaments._form')

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('medicaments.index') }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection