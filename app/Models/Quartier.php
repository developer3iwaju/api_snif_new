<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quartier extends Model
{
    protected $table = 'quartiers';

    protected $fillable = [
        'reference',
        'name',
        'arrondissement_id',
        'commune_id',
        'population',
        'latitude',
        'longitude'
    ];

    // Relations
    public function arrondissement()
    {
        return $this->belongsTo(Arrondissement::class);
    }

    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }
}
