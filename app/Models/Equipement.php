<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipement extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function patrouilles()
    {
        return $this->belongsToMany(Patrouille::class, 'equipement_patrouille')
                ->withTimestamps();
    }

    public function transferts()
    {
        return $this->hasMany(Transfert::class);
    }

    public function attributions()
    {
        return $this->hasMany(AttributionEquipement::class);
    }
}
