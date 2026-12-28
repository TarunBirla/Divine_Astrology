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

Route::get('/db-upgrade', [SetupController::class, 'upgrade'])
    ->middleware('throttle:10,1')
    ->name('setup.upgrade');

Route::get('/catalog-reset', [SetupController::class, 'catalogReset'])
    ->middleware('throttle:10,1')
    ->name('setup.catalog-reset');

Route::get('/certificates-sync', [SetupController::class, 'certificatesSync'])
    ->middleware('throttle:10,1')
    ->name('setup.certificates-sync');

Route::get('/gateway-shipping-sync', [SetupController::class, 'gatewayShippingSync'])
    ->middleware('throttle:10,1')
    ->name('setup.gateway-shipping-sync');

Route::get('/product-types-sync', [SetupController::class, 'productTypesSync'])
    ->middleware('throttle:10,1')
    ->name('setup.product-types-sync');

Route::get('/clear-cache', [SetupController::class, 'clearCache'])
    ->middleware('throttle:10,1')
    ->name('setup.clear-cache');
