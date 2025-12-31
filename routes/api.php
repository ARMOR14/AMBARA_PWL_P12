<?php

use App\Http\Controllers\Api\KontakController; // Jangan lupa menambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/kontak', KontakController::class);