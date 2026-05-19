<?php

use App\Http\Controllers\Api\RecipeController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/recipes', [RecipeController::class, 'index']);
Route::get('/recipes/{recipe}', [RecipeController::class, 'show']);
Route::get('/categories', [RecipeController::class, 'categories']);

Route::post('/reviews', [ReviewController::class, 'store']);
