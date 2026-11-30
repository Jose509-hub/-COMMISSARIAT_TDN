@extends('layouts.app')

@section('content')
        <h1>Inventaire des Équipements</h1>

    @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
        <p><a href="{{ route('equipements.create') }}">+ Ajouter un équipement</a></p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0">
        {{-- ... thead ... --}}
        <tbody>
            @forelse($equipements as $eq)
                <tr>
                    <td>{{ $eq->code_equipement }}</td>
                    <td>{{ $eq->categorie }}</td>
                    <td>{{ $eq->numero_serie_ou_plaque }}</td>
                    <td>{{ $eq->categorie === 'VEHICULE' ? $eq->kilometrage_actuel . ' km' : '-' }}</td>
                    <td>{{ $eq->etat }}</td>
                    <td><strong>{{ $eq->statut }}</strong></td>
                    <td>
                        <a href="{{ route('equipements.show', $eq) }}">Historique</a>
                        @if(in_array(auth()->user()->role, ['Admin', 'Commissaire', 'Policier']))
                            | <a href="{{ route('equipements.edit', $eq) }}">Modifier</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucun équipement enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
