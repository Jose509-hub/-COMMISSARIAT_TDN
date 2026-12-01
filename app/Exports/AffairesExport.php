<?php

namespace App\Exports;

use App\Models\Affaire;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AffairesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return Affaire::with(['enqueteur'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Référence Affaire',
            'Titre / Qualification',
            'Statut',
            'OPJ Enquêteur',
            'Date d\'ouverture',
        ];
    }

    public function map($affaire): array
    {
        return [
            $affaire->numero_affaire ?? ('AFF-' . $affaire->id),
            $affaire->titre ?? $affaire->qualification ?? '-',
            $affaire->statut,
            $affaire->enqueteur ? ($affaire->enqueteur->prenom . ' ' . $affaire->enqueteur->nom) : '-',
            $affaire->created_at?->format('d/m/Y H:i'),
        ];
    }
}