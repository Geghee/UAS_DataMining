<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TomatoDiseaseController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [TomatoDiseaseController::class, 'index'])->name('tomato.index');
Route::post('/detect', [TomatoDiseaseController::class, 'detect'])->name('tomato.detect');
Route::get('/result/{id}', [TomatoDiseaseController::class, 'result'])->name('tomato.result');