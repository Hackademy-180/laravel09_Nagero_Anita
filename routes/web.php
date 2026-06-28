<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;





// ROTTE CON CONTROLLER
// Rotta home

Route::get('/', [HomeController::class, 'index'])->name('home');

// Rotta Articoli

Route::get('/articles', [PublicController::class, 'articles'])->name('articles');

// Rotta form

Route::get('/articles/create', [PublicController::class, 'create'])->name('articles.create');

// Rotta allo storage; al salvataggio di articles;

Route::post('/articles', [PublicController::class, 'store'])->name('articles.store');

