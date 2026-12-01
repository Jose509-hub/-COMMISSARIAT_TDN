<?php

namespace App\Exports;

use App\Models\Plainte;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PlaintesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return Plainte::with(['plaignant', 'agent'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Numéro PV',
            'Type d\'infraction',
            'Statut',
            'Plaignant',
            'Agent rédacteur',
            'Date de dépôt',
        ];
    }

    public function map($plainte): array
    {
        return [
            $plainte->numero_pv ?? ('PL-' . $plainte->id),
            $plainte->type_infraction ?? $plainte->objet ?? '-',
            $plainte->statut,
            $plainte->plaignant ? ($plainte->plaignant->prenom . ' ' . $plainte->plaignant->nom) : '-',
            $plainte->agent ? ($plainte->agent->prenom . ' ' . $plainte->agent->nom) : '-',
            $plainte->created_at?->format('d/m/Y H:i'),
        ];
    }
}