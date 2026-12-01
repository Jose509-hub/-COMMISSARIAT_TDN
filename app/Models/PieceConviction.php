<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PieceConviction extends Model
{
    protected $table = 'piece_convictions';

    protected $fillable = [
        'affaire_id',
        'agent_saisie_id',
        'code_scelle',
        'description',
        'emplacement',
        'date_saisie',
    ];

    protected $casts = [
        'date_saisie' => 'datetime',
    ];

    public function affaire()
    {
        return $this->belongsTo(Affaire::class, 'affaire_id');
    }

    public function agentSaisie()
    {
        return $this->belongsTo(Personnel::class, 'agent_saisie_id');
    }
}
