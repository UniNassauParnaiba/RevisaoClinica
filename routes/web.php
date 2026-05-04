<?php

use App\Http\Controllers\ConsultationsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('consultations', ConsultationsController::class);
