<?php

use App\Http\Controllers\InformaticsTestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/informaticsTestCategories', [InformaticsTestController::class, 'getCategoreisWithCounter']);

Route::get('/informaticsTest', [InformaticsTestController::class, 'getByCategoryId']);
