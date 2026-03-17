<?php

use App\Http\Controllers\ChartsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\DiagnosticController;
use App\Http\Controllers\MachineLearningController;
use App\Http\Controllers\StatisticsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/atividade1', [DataController::class, 'atividade1'])->name('atividade1');
Route::get('/atividade2', [DataController::class, 'atividade2'])->name('atividade2');
Route::get('/atividade3', [StatisticsController::class, 'atividade3'])->name('atividade3');
Route::get('/atividade4', [ChartsController::class, 'atividade4'])->name('atividade4');
Route::get('/atividade5', [MachineLearningController::class, 'atividade5'])->name('atividade5');
Route::get('/atividade6', [DiagnosticController::class, 'atividade6'])->name('atividade6');
