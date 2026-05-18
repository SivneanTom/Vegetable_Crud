<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VegetableController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('vegetables', VegetableController::class);