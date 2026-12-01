<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GardeAVue extends Model
{
    protected $table = 'garde_a_vues';

    protected $fillable = [
        'numero_ecrou',
        'affaire_id',
        'suspect_id',
        'policier_id',
        'date_heure_debut',
        'date_heure_fin_legale',
        'motif',
        'droits_notifies',
        'inventaire_fouille',
        'numero_cellule',
        'statut',
    ];

    protected $casts = [
        'date_heure_debut' => 'datetime',
        'date_heure_fin_legale' => 'datetime',
        'droits_notifies' => 'boolean',
    ];

    public function affaire()
    {
        return $this->belongsTo(Affaire::class, 'affaire_id');
    }

    public function suspect()
    {
        return $this->belongsTo(Personne::class, 'suspect_id');
    }

    public function policier()
    {
        return $this->belongsTo(Personnel::class, 'policier_id');
    }
}

