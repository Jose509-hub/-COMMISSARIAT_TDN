<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personne extends Model
{
    protected $table = 'personnes';

    protected $fillable = [
        'nom',
        'prenom',
        'sexe',
        'date_naissance',
        'a_piece_identite',
        'type_piece',
        'numero_piece',
        'commune',
        'adresse_complete',
        'telephone',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'a_piece_identite' => 'boolean',
        /*'numero_piece' => 'encrypted',*/
    ];


    /* retoune le nom complet de la personne */

    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . mb_strtoupper($this->nom);
    }


    /*
        genere un identifiant provisoire
    */
    public static function genererIdProvisoire(): string
    {
        $annee = now()->year;

        $dernierNumero = static::where('type_piece', 'PROVISOIRE')
            ->whereYear('created_at', $annee)
            ->lockForUpdate()
            ->count();

        $numero = $dernierNumero + 1;

        return sprintf('PROV-%d-%05d', $annee, $numero);
    }

    // Plaintes dans lesquelles la personne est victime
    public function plaintesCommeVictime()
    {
        return $this->hasMany(Plainte::class, 'victime_id');
    }

    // Plaintes dans lesquelles la personne est témoin
    public function plaintesCommeTemoin()
    {
        return $this->belongsToMany(
            Plainte::class,
            'plainte_temoin',
            'personne_id',
            'plainte_id'
        )->withPivot('deposition')->withTimestamps();
    }
}
