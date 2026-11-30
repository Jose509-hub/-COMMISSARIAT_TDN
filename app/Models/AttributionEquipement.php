<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttributionEquipement extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date_sortie' => 'datetime',
            'date_retour' => 'datetime',
        ];
    }

    public function equipement()
    {
        return $this->belongsTo(Equipement::class);
    }

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
