<?php

namespace App\Http\Controllers;

use App\Models\Plainte;
use Barryvdh\DomPDF\Facade\Pdf;

class RecipisseController extends Controller
{
    public function generer(Plainte $plainte)
    {
        // Vérifier que la plainte a été officiellement enregistrée.
        if ($plainte->statut === 'BROUILLON' || !$plainte->numero_pv) {
            return redirect()
                ->route('plaintes.show', $plainte)
                ->with(
                    'error',
                    'Le récépissé est disponible uniquement pour une plainte enregistrée.'
                );
        }

        // Charger les informations nécessaires.
        $plainte->load([
            'victime',
            'policier',
            'temoins',
        ]);

        // Générer le document PDF.
        $pdf = Pdf::loadView('plaintes.recipisse', compact('plainte'));

        // Définir le format du document.
        $pdf->setPaper('A4', 'portrait');

        // Télécharger le récépissé.
        return $pdf->download('Recipisse-' . $plainte->numero_pv . '.pdf');
    }
}
