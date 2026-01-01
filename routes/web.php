<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackgroundController;
use App\Http\Controllers\DriverController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Single-page app route
Route::get('/', [BackgroundController::class, 'index']);

// Change background (cycle)
Route::post('/background/next', [BackgroundController::class, 'next']);

// Upload new background image
Route::post('/background/upload', [BackgroundController::class, 'upload']);
// Delete background
Route::delete('/background/{id}', [BackgroundController::class, 'destroy']);

// Driver management routes
Route::get('/drivers/{backgroundId}', [DriverController::class, 'index']);
Route::post('/drivers', [DriverController::class, 'store']);
Route::delete('/drivers/{id}', [DriverController::class, 'destroy']);
