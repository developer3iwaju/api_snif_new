<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $table = 'departements';

    protected $fillable = [
        'reference',
        'name',
        'capital',
        'population',
        'area',
        'created_at_custom',
        'last_connection'
    ];
}
