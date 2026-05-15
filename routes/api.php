<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout']);
    Route::get('/user', [App\Http\Controllers\AuthController::class, 'user']);
    
    // Routes pour la gestion des utilisateurs
    Route::get('/users', [App\Http\Controllers\UserController::class, 'index']);
    Route::post('/users', [App\Http\Controllers\UserController::class, 'store']);
    Route::get('/users/{id}', [App\Http\Controllers\UserController::class, 'show']);
    Route::put('/users/{id}', [App\Http\Controllers\UserController::class, 'update']);
    Route::delete('/users/{id}', [App\Http\Controllers\UserController::class, 'destroy']);
});


// formation
Route::get('/formations', [App\Http\Controllers\FormationController::class, 'index']);
Route::post('/formations', [App\Http\Controllers\FormationController::class, 'store']);
Route::get('/formations/{id}', [App\Http\Controllers\FormationController::class, 'show']);
Route::put('/formations/{id}', [App\Http\Controllers\FormationController::class, 'update']);
Route::delete('/formations/{id}', [App\Http\Controllers\FormationController::class, 'destroy']);


//   Paiement
Route::get('/paiements', [App\Http\Controllers\PaiementController::class, 'index']);
Route::post('/paiements', [App\Http\Controllers\PaiementController::class, 'store']);
Route::get('/paiements/{id}', [App\Http\Controllers\PaiementController::class, 'show']);
Route::put('/paiements/{id}', [App\Http\Controllers\PaiementController::class, 'update']);
Route::delete('/paiements/{id}', [App\Http\Controllers\PaiementController::class, 'destroy']);


// inscription
Route::get('/inscriptions', [App\Http\Controllers\InscriptionController::class, 'index']);
Route::post('/inscriptions', [App\Http\Controllers\InscriptionController::class, 'store']);
Route::get('/inscriptions/{id}', [App\Http\Controllers\InscriptionController::class, 'show']);
Route::put('/inscriptions/{id}', [App\Http\Controllers\InscriptionController::class, 'update']);
Route::delete('/inscriptions/{id}', [App\Http\Controllers\InscriptionController::class, 'destroy']);


// Suivi
Route::get('/suivis', [App\Http\Controllers\SuiviController::class, 'index']);
Route::post('/suivis', [App\Http\Controllers\SuiviController::class, 'store']);
Route::get('/suivis/{id}', [App\Http\Controllers\SuiviController::class, 'show']);
Route::put('/suivis/{id}', [App\Http\Controllers\SuiviController::class, 'update']);
Route::delete('/suivis/{id}', [App\Http\Controllers\SuiviController::class, 'destroy']);



