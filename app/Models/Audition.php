<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audition extends Model
{
    protected $table = 'auditions';

    protected $fillable = [
        'affaire_id',
        'personne_id',
        'policier_id',
        'date_audition',
        'qualite_personne',
        'compte_rendu',
    ];

    protected $casts = [
        'date_audition' => 'datetime',
    ];

    public function affaire()
    {
        return $this->belongsTo(Affaire::class, 'affaire_id');
    }

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'personne_id');
    }

    public function policier()
    {
        return $this->belongsTo(Personnel::class, 'policier_id');
    }
}

