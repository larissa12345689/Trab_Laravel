<?php

use App\Http\Controllers\petController;
use Illuminate\Support\Facades\Route;

Route::get('/', [petController::class, 'index']);
Route::get('/create',[petController::class,'create']);
Route::post('/store',[petController::class,'store'])->name('pet.store');
Route::delete('/destroy/{id}', [petController::class, 'destroy'])->name('pet.destroy');