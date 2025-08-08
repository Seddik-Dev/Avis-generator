<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AvisController;

Route::get('/', [AvisController::class, 'index'])->name('avis.index');
Route::post('/generate-avis', [AvisController::class, 'generate'])->name('avis.generate');
