<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\EmployeController;
use App\Http\Controllers\VoitureController;

Route::resource('employes', EmployeController::class);
Route::resource('voitures', VoitureController::class);