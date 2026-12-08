<?php

use App\Http\Controllers\DestinationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StatisticsController;
use Illuminate\Support\Facades\Route;

// Úvodná stránka s formulárom
Route::get('/', [SearchController::class, 'index'])->name('home');

// Výsledky vyhľadávania
Route::post('/results', [SearchController::class, 'results'])->name('search.results');

// Zoznam všetkých destinácií
Route::get('/destinations', [DestinationController::class, 'index'])->name('destination.index');

// Detail destinácie
Route::get('/destination/{id}', [DestinationController::class, 'show'])->name('destination.show');

// Porovnanie dvoch destinácií
Route::get('/compare', [DestinationController::class, 'compare'])->name('destination.compare');

// Štatistiky
Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
