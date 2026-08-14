@extends('layouts.main')

@section('title', 'Catégories')

@section('content')

<h2 class="mb-4"><i class="fas fa-tags me-2"></i>Catégories</h2>

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Nouvelle catégorie</div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                               placeholder="Ex : Antibiotique" value="{{ old('nom') }}">
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>Nom</th>
                            <th>Médicaments</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $categorie)
                            <tr>
                                <td>{{ $categorie->nom }}</td>
                                <td><span class="badge bg-secondary">{{ $categorie->medicaments_count }}</span></td>
                                <td class="text-end">
                                    @if (auth()->user()->isAdmin())
                                        <form action="{{ route('categories.destroy', $categorie) }}" method="POST"
                                              onsubmit="return confirm('Supprimer cette catégorie ?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Aucune catégorie.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection