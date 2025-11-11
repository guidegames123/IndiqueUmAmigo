<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndicacaoController;

Route::get('/indicacoes', [IndicacaoController::class, 'index']);
Route::post('/indicar', [IndicacaoController::class, 'store']);
