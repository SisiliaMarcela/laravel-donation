<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'landing']);
Route::delete('/logout', [HomeController::class, 'logout']);