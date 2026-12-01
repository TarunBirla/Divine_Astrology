<?php

use App\Http\Controllers\SetupController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| One-Time Browser Installation Routes (/setup)
|--------------------------------------------------------------------------
*/

Route::get('/setup', [SetupController::class, 'index'])->name('setup.index');
Route::post('/setup/run', [SetupController::class, 'run'])
    ->middleware('throttle:5,1')
    ->name('setup.run');
