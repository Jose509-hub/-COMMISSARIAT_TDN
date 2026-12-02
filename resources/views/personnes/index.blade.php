
@extends('layouts.app')

@section('title', 'Liste des personnes')
@section('page-heading', 'Gestion des personnes')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Liste des personnes</h4>
        <p class="text-muted mb-0">Consultez les citoyens enregistrés dans le système.</p>
    </div>

    <a href="{{ route('personnes.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>
        Ajouter une personne
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        @if($personnes->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nom complet</th>
                            <th>Sexe</th>
                            <th>Pièce d'identité</th>
                            <th>Commune</th>
                            <th>Téléphone</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($personnes as $personne)
                            <tr>
                                <td>{{ $personne->id }}</td>

                                <td class="fw-semibold">
                                    {{ $personne->nom_complet }}
                                </td>

                                <td>
                                    {{ $personne->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                                </td>

                                <td>
                                    <span class="badge {{ $personne->a_piece_identite ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $personne->type_piece }}
                                    </span>
                                </td>

                                <td>{{ $personne->commune }}</td>

                                <td>{{ $personne->telephone ? '+509 ' . $personne->telephone : 'Non renseigné' }}</td>

                                <td class="text-center">
                                    <a href="{{ route('personnes.show', $personne) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Consulter">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('personnes.edit', $personne) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('personnes.destroy', $personne) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette personne ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Total : {{ $personnes->total() }} personne(s)
                </small>

                {{ $personnes->links('pagination::bootstrap-5') }}
            </div>

        @else

            <div class="text-center py-5">
                <i class="bi bi-people display-4 text-muted"></i>
                <h5 class="mt-3">Aucune personne enregistrée</h5>
                <p class="text-muted">Commencez par ajouter une personne.</p>

                <a href="{{ route('personnes.create') }}" class="btn btn-primary">
                    Ajouter une personne
                </a>
            </div>

        @endif

    </div>
</div>

@endsection
