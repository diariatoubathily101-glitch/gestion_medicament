<div class="mb-3">
    <label for="nom_commercial" class="form-label">Nom commercial</label>
    <input type="text" name="nom_commercial" id="nom_commercial"
           class="form-control @error('nom_commercial') is-invalid @enderror"
           value="{{ old('nom_commercial', $medicament->nom_commercial ?? '') }}">
    @error('nom_commercial')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="categorie_id" class="form-label">Catégorie</label>
    <select name="categorie_id" id="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror">
        <option value="">-- Choisir une catégorie --</option>
        @foreach ($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected(old('categorie_id', $medicament->categorie_id ?? '') == $categorie->id)>
                {{ $categorie->nom }}
            </option>
        @endforeach
    </select>
    @error('categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">
        Pas de catégorie qui convient ? <a href="{{ route('categories.index') }}" target="_blank">Gérer les catégories</a>
    </div>
</div>
<div class="mb-3">
    <label for="fournisseur_id" class="form-label">Fournisseur</label>
    <select name="fournisseur_id" id="fournisseur_id" class="form-select @error('fournisseur_id') is-invalid @enderror">
        <option value="">-- Aucun --</option>
        @foreach ($fournisseurs as $fournisseur)
            <option value="{{ $fournisseur->id }}" @selected(old('fournisseur_id', $medicament->fournisseur_id ?? '') == $fournisseur->id)>
                {{ $fournisseur->nom }}
            </option>
        @endforeach
    </select>
    @error('fournisseur_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="forme" class="form-label">Forme</label>
    <select name="forme" id="forme" class="form-select @error('forme') is-invalid @enderror">
        <option value="">-- Choisir --</option>
        @foreach (['Comprimé', 'Sirop', 'Injection'] as $forme)
            <option value="{{ $forme }}" @selected(old('forme', $medicament->forme ?? '') == $forme)>
                {{ $forme }}
            </option>
        @endforeach
    </select>
    @error('forme')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="quantite_stock" class="form-label">Quantité en stock</label>
    <input type="number" min="0" name="quantite_stock" id="quantite_stock"
           class="form-control @error('quantite_stock') is-invalid @enderror"
           value="{{ old('quantite_stock', $medicament->quantite_stock ?? 0) }}">
    @error('quantite_stock')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="date_peremption" class="form-label">Date de péremption</label>
    <input type="date" name="date_peremption" id="date_peremption"
           class="form-control @error('date_peremption') is-invalid @enderror"
           value="{{ old('date_peremption', isset($medicament) ? $medicament->date_peremption->format('Y-m-d') : '') }}">
    @error('date_peremption')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>