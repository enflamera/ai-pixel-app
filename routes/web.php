<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;

Route::get('/', [ImageController::class, 'index'])->name('index');
Route::post('/generate', [ImageController::class, 'generate'])->name('generate');