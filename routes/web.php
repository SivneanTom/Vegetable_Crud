<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VegetableController;

Route::get('/', function () {
    return redirect('/vegetables');
});;

Route::resource('vegetables', VegetableController::class);