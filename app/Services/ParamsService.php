<?php

namespace App\Services;

use App\Interfaces\ParamsInterface;

class ParamsService
{
    protected $paramsRepository;

    public function __construct(ParamsInterface $paramsRepository)
    {
        $this->paramsRepository = $paramsRepository;
    }

    public function listDepartements()
    {
        return $this->paramsRepository->getAllDepartements();
    }

    // Listing des communes
    public function listCommunes()
    {
        return $this->paramsRepository->getAllCommunes();
    }

    // Listing des arrondissements
    public function listArrondissements()
    {
        return $this->paramsRepository->getAllArrondissements();
    }

    // Listing des quartiers
    public function listQuartiers()
    {
        return $this->paramsRepository->getAllQuartiers();
    }
}
