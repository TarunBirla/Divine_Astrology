<?php

use App\Http\Controllers\SetupController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| One-Time Browser Installation Route (/setup)
|--------------------------------------------------------------------------
*/

Route::get('/setup', [SetupController::class, 'index'])
    ->middleware('throttle:10,1')
    ->name('setup.index');
