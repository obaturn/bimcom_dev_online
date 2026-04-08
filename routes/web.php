<?php

use App\Http\Controllers\ElectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ElectionController::class, 'pollingUnits'])->name('home');
Route::get('/polling-units', [ElectionController::class, 'pollingUnits'])->name('polling-units');
Route::get('/polling-unit/{id}/results', [ElectionController::class, 'pollingUnitResults'])->name('polling-unit-results');

Route::get('/lga-results', [ElectionController::class, 'lgaResults'])->name('lga-results');

Route::get('/add-result', [ElectionController::class, 'addResult'])->name('add-result');
Route::post('/add-result', [ElectionController::class, 'storeResult'])->name('store-result');

Route::get('/get-lgas/{stateId}', [ElectionController::class, 'getLgasByState']);
Route::get('/get-wards/{lgaId}', [ElectionController::class, 'getWardsByLga']);
Route::get('/get-polling-units/{wardId}', [ElectionController::class, 'getPollingUnitsByWard']);
