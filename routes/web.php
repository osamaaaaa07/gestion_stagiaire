<?php

use App\Http\Controllers\FormationController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\StagiaireController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/stagiaires', [StagiaireController::class, 'index']);
Route::get('/stagiaires/create', [StagiaireController::class, 'create']);
Route::post('/stagiaires/store', [StagiaireController::class, 'store']);
Route::get('/stagiaires/edit/{id}', [StagiaireController::class, 'edit']);
Route::post('/stagiaires/update/{id}', [StagiaireController::class, 'update']);
Route::delete('/stagiaires/destroy/{id}', [StagiaireController::class, 'destroy']);
Route::get('/stagiaire/{id}/modules', [StagiaireController::class, 'stagiaire_module']);
Route::get('/modules', [ModuleController::class, 'index']);
Route::get('/modules/create', [ModuleController::class, 'create']);
Route::post('/modules/store', [ModuleController::class, 'store']);
Route::get('/modules/edit/{id}', [ModuleController::class, 'edit']);
Route::post('/modules/update/{id}', [ModuleController::class, 'update']);
Route::delete('/modules/destroy/{id}', [ModuleController::class, 'destroy']);
Route::get('/module/{id}/stagiaires', [ModuleController::class, 'module_stagiaire']);
Route::get('/formations', [FormationController::class, 'index']);
Route::get('/formations/create', [FormationController::class, 'create']);
Route::post('/formations/store', [FormationController::class, 'store']);
Route::get('/formations/edit/{id}', [FormationController::class, 'edit']);
Route::post('/formations/update/{id}', [FormationController::class, 'update']);
Route::delete('/formations/destroy/{id}', [FormationController::class, 'destroy']);
Route::get('/formation/{id}/stagiaires', [FormationController::class, 'formation_stagiaire']);
