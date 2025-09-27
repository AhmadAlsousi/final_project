<?php

use App\Http\Controllers\API\Customer\SliderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/Home', [SliderController::class, 'index']);


