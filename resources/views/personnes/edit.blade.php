
@extends('layouts.app')

@section('title', 'Modifier une personne')
@section('page-heading', 'Modification d’une personne')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Modifier les informations</h4>
    <p class="text-muted">Personne concernée : {{ $personne->nom_complet }}</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('personnes.update', $personne) }}" method="POST">
            @csrf
            @method('PUT')

            <h6 class="text-primary fw-bold mb-3">
                <i class="bi bi-person me-2"></i>Informations personnelles
            </h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nom *</label>
                    <input type="text" name="nom"
                           class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom', $personne->nom) }}" required>

                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Prénom *</label>
                    <input type="text" name="prenom"
                           class="form-control @error('prenom') is-invalid @enderror"
                           value="{{ old('prenom', $personne->prenom) }}" required>

                    @error('prenom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sexe *</label>
                    <select name="sexe" class="form-select @error('sexe') is-invalid @enderror" required>
                        <option value="M" {{ old('sexe', $personne->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                        <option value="F" {{ old('sexe', $personne->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                    </select>

                    @error('sexe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date de naissance *</label>
                    <input type="date" name="date_naissance"
                           class="form-control @error('date_naissance') is-invalid @enderror"
                           value="{{ old('date_naissance', $personne->date_naissance->format('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}" required>

                    @error('date_naissance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">

                    <label class="form-label">Possède une pièce d'identité ? *</label>
                    <select name="a_piece_identite"  id="a_piece_identite" class="form-select @error('a_piece_identite') is-invalid @enderror" required>
                        <option value="1" {{ old('a_piece_identite', $personne->a_piece_identite ? '1' : '0') == '1' ? 'selected' : '' }}>Oui</option>
                        <option value="0" {{ old('a_piece_identite', $personne->a_piece_identite ? '1' : '0') == '0' ? 'selected' : '' }}>Non</option>
                    </select>

                    @error('a_piece_identite')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Type de pièce</label>
                    <select name="type_piece" id="type_piece" class="form-select @error('type_piece') is-invalid @enderror">
                        <option value="">Sélectionner</option>
                        <option value="CIN" {{ old('type_piece', $personne->type_piece) == 'CIN' ? 'selected' : '' }}>CIN</option>
                        <option value="NIF" {{ old('type_piece', $personne->type_piece) == 'NIF' ? 'selected' : '' }}>NIF</option>
                    </select>

                    @error('type_piece')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Numéro de pièce</label>
                    <input type="text" name="numero_piece" id="numero_piece"
                           class="form-control @error('numero_piece') is-invalid @enderror"
                           value="{{ old('numero_piece', $personne->numero_piece) }}">

                    @error('numero_piece')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            <h6 class="text-primary fw-bold mb-3">
                <i class="bi bi-geo-alt me-2"></i>Coordonnées
            </h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Commune *</label>
                    <input type="text" name="commune"
                           class="form-control @error('commune') is-invalid @enderror"
                           value="{{ old('commune', $personne->commune) }}" required>

                    @error('commune')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone"
                           class="form-control @error('telephone') is-invalid @enderror"
                           value="{{ old('telephone', $personne->telephone) }}">

                    @error('telephone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Adresse complète *</label>
                    <textarea name="adresse_complete"
                              class="form-control @error('adresse_complete') is-invalid @enderror"
                              rows="3" required>{{ old('adresse_complete', $personne->adresse_complete) }}</textarea>

                    @error('adresse_complete')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('personnes.index') }}" class="btn btn-light border">
                    Annuler
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> Enregistrer les modifications
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const possession = document.getElementById('a_piece_identite');
    const typePiece = document.getElementById('type_piece');
    const numeroPiece = document.getElementById('numero_piece');

    function verifierPiece() {

        const possedePiece = possession.value === '1';

        typePiece.disabled = !possedePiece;
        numeroPiece.disabled = !possedePiece;

        if (!possedePiece) {
            typePiece.value = '';
            numeroPiece.value = '';
        }
    }

    possession.addEventListener('change', verifierPiece);

    verifierPiece();
});
</script>
*/
@endsection
