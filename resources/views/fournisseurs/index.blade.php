@extends('layouts.main')

@section('title', 'Fournisseurs')

@section('content')

<h2 class="mb-4"><i class="fas fa-truck me-2"></i>Fournisseurs</h2>

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Nouveau fournisseur</div>
            <div class="card-body">
                <form action="{{ route('fournisseurs.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small text-muted">Nom</label>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                               placeholder="Ex : Laborex Mali" value="{{ old('nom') }}">
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Contact</label>
                        <input type="text" name="contact" class="form-control @error('contact') is-invalid @enderror"
                               placeholder="Nom du contact" value="{{ old('contact') }}">
                        @error('contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Téléphone</label>
                        <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone') }}">
                        @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>Nom</th>
                                <th>Contact</th>
                                <th>Téléphone</th>
                                <th>Médicaments</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($fournisseurs as $fournisseur)
                                <tr>
                                    <td>{{ $fournisseur->nom }}</td>
                                    <td>{{ $fournisseur->contact ?? '—' }}</td>
                                    <td>{{ $fournisseur->telephone ?? '—' }}</td>
                                    <td><span class="badge bg-secondary">{{ $fournisseur->medicaments_count }}</span></td>
                                    <td class="text-end">
                                        <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST"
      onsubmit="return confirm('Supprimer ce fournisseur ?');" class="d-inline">
    @csrf
    @method('DELETE')
    @if (auth()->user()->isAdmin())
        <button type="submit" class="btn btn-sm btn-outline-danger">
            <i class="fas fa-trash"></i>
        </button>
    @endif
</form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Aucun fournisseur.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection