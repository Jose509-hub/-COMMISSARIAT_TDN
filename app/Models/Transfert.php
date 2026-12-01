<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfert extends Model
{
    protected $table = 'transferts';

    protected $fillable = [
        'numero_ordre',
        'garde_a_vue_id',
        'vehicule_id',
        'destination',
        'date_heure_prevue',
        'statut',
    ];

    protected $casts = [
        'date_heure_prevue' => 'datetime',
    ];

    public function gardeAVue()
    {
        return $this->belongsTo(GardeAVue::class, 'garde_a_vue_id');
    }

    public function vehicule()
    {
        return $this->belongsTo(Equipement::class, 'vehicule_id');
    }

    public function personnels()
    {
        return $this->belongsToMany(
            Personnel::class,
            'personnel_transfert',
            'transfert_id',
            'personnel_id'
        )->withTimestamps();
    }
}
