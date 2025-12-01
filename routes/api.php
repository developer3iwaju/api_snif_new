<?php

use App\Http\Controllers\Api\ParamsController;

Route::get('/params/departements', [ParamsController::class, 'departements']);

// Listing des communes
Route::get('/params/communes', [ParamsController::class, 'communes']);

// Listing des arrondissements
Route::get('/params/arrondissements', [ParamsController::class, 'arrondissements']);

// Listing des quartiers
Route::get('/params/quartiers', [ParamsController::class, 'quartiers']);
