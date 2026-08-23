<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/change-language/{lang}', [HomeController::class, 'changeLanguage'])
    ->name('change.language');