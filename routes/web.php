<?php

use App\Http\Controllers\CobaController;
use App\Http\Controllers\BotolController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('test');
});

Route::get('/coba', function () {
    return view('coba');
});

Route::get('bebas', [CobaController::class, 'index']);

Route::get('botoll', [BotolController::class, 'botolminum']);
