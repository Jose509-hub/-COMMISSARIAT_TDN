<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plainte extends Model
{
    protected $table = 'plaintes';

    protected $fillable = [
        'numero_pv',
        'policier_id',
        'victime_id',
        'date_depot',
        'date_faits',
        'lieu_faits',
        'nature_infraction',
        'description',
        'statut',
    ];

    protected $casts = [
        'date_depot' => 'datetime',
        'date_faits' => 'datetime',
    ];

    // Policier qui a enregistré la plainte
    public function policier()
    {
        return $this->belongsTo(Personnel::class, 'policier_id');
    }

    // Victime concernée par la plainte
    public function victime()
    {
        return $this->belongsTo(Personne::class, 'victime_id');
    }

    // Avenants associés à la plainte
    public function avenants()
    {
        return $this->hasMany(AvenantPlainte::class, 'plainte_id');
    }

    // Témoins associés à la plainte
    public function temoins()
    {
        return $this->belongsToMany(
            Personne::class,
            'plainte_temoin',
            'plainte_id',
            'personne_id'
        )->withPivot('deposition')->withTimestamps();
    }
    // Affaires auxquelles cette plainte est associée
    public function affaires()
    {
        return $this->belongsToMany(
            Affaire::class,
            'affaire_plainte',
            'plainte_id',
            'affaire_id'
        )->withTimestamps();
    }
}
