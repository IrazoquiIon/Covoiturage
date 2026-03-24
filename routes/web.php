<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\VoitureController;

Route::get('/', function () {
    return view('welcome');
});

// Routes employés
Route::get('/employes/{employe}', [EmployeController::class, 'show'])
    ->middleware(['employe.has.campus', 'employe.has.voiture'])
    ->name('employes.show');

Route::resource('employes', EmployeController::class)->except(['show']);

// Route pour ajouter une voiture à un employé 
Route::get('/employes/{id}/ajouter-voiture', [VoitureController::class, 'createPourEmploye'])
    ->name('voitures.create.pour');

// Routes voitures 
Route::get('/voitures/{voiture}', [VoitureController::class, 'show'])
    ->middleware('voiture.pas.bus')
    ->name('voitures.show');

Route::resource('voitures', VoitureController::class)->except(['show']);