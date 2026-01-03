<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;


Route::prefix('V1')->group(function (){
    Route::post('login',[AuthController::class,'login']);

    Route::get('posts/{post}',[PostController::class,'show']);
     Route::get('posts',[PostController::class,'index']);

    Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('categories',CategoryController::class);
    Route::get('categories-with-posts',[CategoryController::class,'getCategoriesWithPosts']);

   // Route::apiResource('posts',PostController::class);

   Route::post('posts',[PostController::class,'store']);

   Route::put('posts/{post}',[PostController::class,'update']);
   Route::delete('posts/{post}',[PostController::class,'destroy']);
});
});

