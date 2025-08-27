<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasticceriaController;

Route::get('/', [PasticceriaController::class, 'welcome'])->name('welcome');

Route::get('/chi-siamo', [PasticceriaController::class, 'chiSiamo'])->name('chiSiamo');

Route::get('/chi-siamo/detail/{name}', [PasticceriaController::class, 'chiSiamoDetail'])->name('chiSiamoDetail');

Route::get('/contatti', [PasticceriaController::class, 'contatti'])->name('contatti');

Route::get('/ricette', [PasticceriaController::class, 'ricette'])->name('ricette');

Route::get('/ricetta/detail/{id}', [PasticceriaController::class, 'ricettaDetail'])->name('ricettaDetail');
