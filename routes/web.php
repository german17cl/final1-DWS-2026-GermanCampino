<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChampionshipController;

Route::get('/', [ChampionshipController::class, 'index'])
    ->name('championship.index');

    Route::get('/create', [ChampionshipController::class, 'create'])->name('championship.create');


Route::delete('/{championship}', [ChampionshipController::class, 'destroy'])->name('championship.destroy');

Route::get('/{championship}', [ChampionshipController::class, 'show'])
    ->name('championships.show');