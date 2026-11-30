<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affaire extends Model
{
    protected $table = 'affaires';

    protected $fillable = [
        'numero_affaire',
        'enqueteur_id',
        'commissaire_id',
        'titre',
        'qualification_penale',
        'date_ouverture',
        'statut',
        'note_cloture',
    ];

    protected $casts = [
        'date_ouverture' => 'datetime',
    ];

    // Policier chargé de l'enquête
    public function enqueteur()
    {
        return $this->belongsTo(Personnel::class, 'enqueteur_id');
    }

    // Commissaire responsable
    public function commissaire()
    {
        return $this->belongsTo(Personnel::class, 'commissaire_id');
    }

    // Plaintes associées à cette affaire
    public function plaintes()
    {
        return $this->belongsToMany(
            Plainte::class,
            'affaire_plainte',
            'affaire_id',
            'plainte_id'
        )->withTimestamps();
    }

    public function gardesAVue()
    {
        return $this->hasMany(GardeAVue::class, 'affaire_id');
    }

    public function auditions()
    {
        return $this->hasMany(Audition::class, 'affaire_id');
    }

    public function piecesConviction()
    {
        return $this->hasMany(PieceConviction::class, 'affaire_id');
    }
}