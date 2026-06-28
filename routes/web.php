<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;




// ROTTE CON CONTROLLER
// Rotta home

Route::get('/', [PublicController::class, 'index'])->name('home');

// Rotta Articoli

Route::get('/articoli', [PublicController::class, 'articoli'])->name('articoli');

// Rotta form

Route::get('/articoli/crea', [PublicController::class, 'crea'])->name('articoli.crea');

// Rotta allo storage; al salvataggio di articoli;

Route::post('/articoli', [PublicController::class, 'store'])->name('articoli.store');


// Rotta per eliminar articolo

// Route::delete('/articoli/{article}', [PublicController::class, 'destroy'])->name('articoli.destroy');