<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChampionshipController;

Route::get('/', [ChampionshipController::class, 'index'])
    ->name('championship.index');

    Route::get('/championship/create', [ChampionshipController::class, 'create'])->name('championship.create');