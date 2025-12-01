<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    protected $table = 'communes';

    protected $fillable = [
        'reference',
        'name',
        'departement_id',
        'population',
        'latitude',
        'longitude',
        'created_at_custom',
        'last_connection'
    ];

    // Relations
    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function arrondissements()
    {
        return $this->hasMany(Arrondissement::class);
    }
}
