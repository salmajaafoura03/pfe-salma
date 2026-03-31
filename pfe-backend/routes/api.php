<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\LivrableController;
use App\Http\Controllers\Api\SoutenanceController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    Route::apiResource('subjects', SubjectController::class);
    Route::patch('subjects/{subject}/approve', [SubjectController::class, 'approve']);
    Route::patch('subjects/{subject}/reject',  [SubjectController::class, 'reject']);
    Route::patch('subjects/{subject}/assign',  [SubjectController::class, 'assignStudent']);

    Route::apiResource('livrables', LivrableController::class);
    Route::patch('livrables/{livrable}/validate', [LivrableController::class, 'validate']);

    Route::apiResource('soutenances', SoutenanceController::class);
    Route::post('soutenances/{soutenance}/jury',  [SoutenanceController::class, 'addJury']);
    Route::post('soutenances/{soutenance}/notes', [SoutenanceController::class, 'submitNotes']);
});
