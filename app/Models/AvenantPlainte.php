<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvenantPlainte extends Model
{
    protected $table = 'avenant_plaintes';

    protected $fillable = [
        'plainte_id',
        'policier_id',
        'numero_avenant',
        'date_ajout',
        'contenu',
    ];

    protected $casts = [
        'date_ajout' => 'datetime',
    ];

    // Plainte concernée par cet avenant
    public function plainte()
    {
        return $this->belongsTo(Plainte::class, 'plainte_id');
    }

    // Policier ayant ajouté cet avenant
    public function policier()
    {
        return $this->belongsTo(Personnel::class, 'policier_id');
    }
}
