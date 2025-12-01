<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ParamsService;

class ParamsController extends Controller
{
    protected $paramsService;

    public function __construct(ParamsService $paramsService)
    {
        $this->paramsService = $paramsService;
    }

    public function departements()
    {
        $data = $this->paramsService->listDepartements();

        return response()->json([
            'success' => true,
            'message' => 'Liste des départements',
            'data'    => $data
        ]);
    }

    // Listing des communes
    public function communes()
    {
        $data = $this->paramsService->listCommunes();

        return response()->json([
            'success' => true,
            'message' => 'Liste des communes',
            'data'    => $data
        ]);
    }

    // Listing des arrondissements
    public function arrondissements()
    {
        $data = $this->paramsService->listArrondissements();

        return response()->json([
            'success' => true,
            'message' => 'Liste des arrondissements',
            'data'    => $data
        ]);
    }

    // Listing des quartiers
    public function quartiers()
    {
        $data = $this->paramsService->listQuartiers();

        return response()->json([
            'success' => true,
            'message' => 'Liste des quartiers',
            'data'    => $data
        ]);
    }
}
