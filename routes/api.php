<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\CategoryController;

Route::prefix('V1')->group(function (){
    Route::apiResource('categories',CategoryController::class);
    Route::get('categories-with-posts',CategoryController::class,'getCategoriesWithPosts');
    Route::apiResource('posts',PostController::class);
});
