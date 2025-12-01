<?php

namespace App\Repositories;

use App\Interfaces\ParamsInterface;
use App\Models\Departement;
use App\Models\Commune;
use App\Models\Arrondissement;
use App\Models\Quartier;

class ParamsRepository implements ParamsInterface
{
    public function getAllDepartements()
    {
        return Departement::orderBy('name', 'ASC')->get();
    }

    // Listing des communes
    public function getAllCommunes()
    {
        return Commune::orderBy('name', 'ASC')->get();
    }

    // Listing des arrondissements
    public function getAllArrondissements()
    {
        return Arrondissement::orderBy('name', 'ASC')->get();
    }

    // Listing des quartiers
    public function getAllQuartiers()
    {
        return Quartier::orderBy('name', 'ASC')->get();
    }
}
