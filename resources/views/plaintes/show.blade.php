@extends('layouts.app')

@section('title', 'Détails de la plainte')
@section('page-heading', 'Détails de la plainte')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Détails de la plainte</h4>
        <p class="text-muted mb-0">
            Consultation des informations de la plainte.
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('plaintes.index') }}"
           class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Retour
        </a>

        <a href="{{ route('plaintes.edit', $plainte) }}"
           class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>
            Modifier
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                Informations générales
            </h5>

            @if($plainte->statut === 'BROUILLON')
                <span class="badge bg-secondary">Brouillon</span>
            @elseif($plainte->statut === 'ENREGISTREE')
                <span class="badge bg-success">Enregistrée</span>
            @else
                <span class="badge bg-warning text-dark">
                    En cours d'instruction
                </span>
            @endif


            {{-- Bouton de validation --}}
            @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
                @if($plainte->statut === 'BROUILLON')
                    <form action="{{ route('plaintes.valider', $plainte) }}"
                        method="POST"
                        onsubmit="return confirm('Voulez-vous vraiment valider officiellement cette plainte ?');">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Valider officiellement
                        </button>
                    </form>
                @endif
            @endif

            {{-- En cours d'instruction --}}
            @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
                @if($plainte->statut === 'ENREGISTREE')
                    <form action="{{ route('plaintes.instruction', $plainte) }}"
                        method="POST"
                        onsubmit="return confirm('Voulez-vous mettre cette plainte en cours d’instruction ?');">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-search me-1"></i>
                            Mettre en instruction
                        </button>
                    </form>
                @endif
            @endif

            @if($plainte->statut !== 'BROUILLON')
                <a href="{{ route('plaintes.recipisse', $plainte) }}"
                class="btn btn-outline-danger"
                target="_blank">
                    <i class="bi bi-file-earmark-pdf"></i>
                    Télécharger le récépissé PDF
                </a>
            @endif
        </div>


        <div class="row g-4">

            <div class="col-md-6">
                <label class="text-muted small">Numéro du procès-verbal</label>
                <p class="fw-semibold">
                    {{ $plainte->numero_pv ?? 'Non attribué' }}
                </p>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Victime</label>
                <p class="fw-semibold">
                    {{ $plainte->victime->prenom }}
                    {{ mb_strtoupper($plainte->victime->nom) }}
                </p>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Policier responsable</label>
                <p class="fw-semibold">
                    {{ $plainte->policier->prenom }}
                    {{ mb_strtoupper($plainte->policier->nom) }}
                </p>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Date du dépôt</label>
                <p class="fw-semibold">
                    {{ $plainte->date_depot->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Date des faits</label>
                <p class="fw-semibold">
                    {{ $plainte->date_faits->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Lieu des faits</label>
                <p class="fw-semibold">{{ $plainte->lieu_faits }}</p>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Nature de l'infraction</label>
                <p class="fw-semibold">{{ $plainte->nature_infraction }}</p>
            </div>

            <div class="col-12">
                <label class="text-muted small">Description des faits</label>
                <div class="bg-light rounded p-3">
                    {{ $plainte->description }}
                </div>
            </div>

        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-people text-primary me-2"></i>
                Témoins
            </h5>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('plaintes.temoins.ajouter', $plainte) }}"
              method="POST"
              class="border rounded p-3 mb-4">

            @csrf

            <h6 class="fw-bold mb-3">Ajouter un témoin</h6>

            <div class="mb-3">
                <label class="form-label">Sélectionner une personne</label>

                <select name="personne_id" class="form-select" required>
                    <option value="">Choisir une personne</option>

                    @foreach($personnes as $personne)
                        <option value="{{ $personne->id }}"
                            {{ old('personne_id') == $personne->id ? 'selected' : '' }}>
                            {{ $personne->prenom }}
                            {{ mb_strtoupper($personne->nom) }}
                        </option>
                    @endforeach

                </select>

                @error('personne_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Déposition du témoin</label>

                <textarea name="deposition"
                          class="form-control"
                          rows="3"
                          placeholder="Saisir la déposition du témoin...">{{ old('deposition') }}</textarea>

                @error('deposition')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Ajouter le témoin
            </button>

        </form>

        <h6 class="fw-bold mb-3">Témoins associés</h6>

        @forelse($plainte->temoins as $temoin)

            <div class="border rounded p-3 mb-2">

                <div class="d-flex justify-content-between align-items-center">

                    <strong>
                        {{ $temoin->prenom }}
                        {{ mb_strtoupper($temoin->nom) }}
                    </strong>

                    <form action="{{ route('plaintes.temoins.supprimer', [$plainte, $temoin]) }}"
                          method="POST"
                          onsubmit="return confirm('Retirer ce témoin de la plainte ?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                            Retirer
                        </button>

                    </form>

                </div>

                <form action="{{ route('plaintes.temoins.modifier', [$plainte, $temoin]) }}"
                    method="POST"
                    class="mt-3">

                    @csrf
                    @method('PUT')

                    <div class="mb-2">
                        <label class="form-label">Déposition</label>

                        <textarea name="deposition"
                                class="form-control"
                                rows="3">{{ $temoin->pivot->deposition }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Modifier la déposition
                    </button>

                </form>

            </div>

        @empty

            <p class="text-muted">
                Aucun témoin associé à cette plainte.
            </p>

        @endforelse

    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-journal-text text-primary me-2"></i>
            Gestion des avenants
        </h5>

        {{-- Formulaire d'ajout --}}
        <div class="border rounded p-3 mb-4">

            <h6 class="fw-bold mb-3">Ajouter un avenant</h6>

            <form action="{{ route('plaintes.avenants.ajouter', $plainte) }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Policier responsable *</label>

                    <select name="policier_id" class="form-select" required>
                        <option value="">Sélectionner un policier</option>

                        @foreach($policiers as $policier)
                            <option value="{{ $policier->id }}"
                                {{ old('policier_id') == $policier->id ? 'selected' : '' }}>
                                {{ $policier->matricule }} -
                                {{ $policier->prenom }} {{ $policier->nom }}
                                ({{ $policier->grade }})
                            </option>
                        @endforeach

                    </select>

                    @error('policier_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Contenu de l'avenant *</label>

                    <textarea name="contenu"
                              class="form-control"
                              rows="4"
                              placeholder="Saisir les informations complémentaires..."
                              required>{{ old('contenu') }}</textarea>

                    @error('contenu')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Ajouter l'avenant
                </button>

            </form>

        </div>

        {{-- Liste des avenants --}}
        <h6 class="fw-bold mb-3">Avenants enregistrés</h6>

        @forelse($plainte->avenants as $avenant)

            <div class="border rounded p-3 mb-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <strong>{{ $avenant->numero_avenant }}</strong>

                        <div class="text-muted small">
                            Ajouté le
                            {{ $avenant->date_ajout->format('d/m/Y à H:i') }}
                        </div>
                    </div>

                    <form action="{{ route('plaintes.avenants.supprimer', [$plainte, $avenant]) }}"
                          method="POST"
                          onsubmit="return confirm('Voulez-vous vraiment supprimer cet avenant ?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                            Supprimer
                        </button>

                    </form>

                </div>

                <hr>

                <p class="mb-0">{{ $avenant->contenu }}</p>

            </div>

        @empty

            <p class="text-muted">
                Aucun avenant enregistré pour cette plainte.
            </p>

        @endforelse

    </div>
</div>

@endsection