<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patrouille extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date_heure_debut' => 'datetime',
            'date_heure_fin' => 'datetime',
        ];
    }

    public function equipements()
    {
        return $this->belongsToMany(Equipement::class, 'equipement_patrouille')
                ->withTimestamps();
    }

    public function personnels()
    {
        return $this->belongsToMany(Personnel::class, 'patrouille_personnel')
                    ->withTimestamps();
    }

    public function commissaire()
    {
        return $this->belongsTo(Personnel::class, 'commissaire_id');
    }
}
