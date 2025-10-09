<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InformaticsTestController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');
});

Route::get('/informaticsTest/categories', [InformaticsTestController::class, 'getCategories']);

Route::get('/informaticsTest', [InformaticsTestController::class, 'getByCategoryId']);

Route::get('/informaticsTest/questions', [InformaticsTestController::class, 'getQuestions']);

Route::post('/informaticsTest/question', [InformaticsTestController::class, 'addQuestion'])
    ->middleware('auth:sanctum');
