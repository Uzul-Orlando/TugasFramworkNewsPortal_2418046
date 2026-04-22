<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryService;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| CATEGORY API
|--------------------------------------------------------------------------
*/

Route::get('/categories', [CategoryService::class,'get']);

Route::get('/categories/{id}', [CategoryService::class,'detail']);

Route::post('/categories', [CategoryService::class,'store']);

Route::put('/categories/{id}', [CategoryService::class,'update']);

Route::delete('/categories/{id}', [CategoryService::class,'destroy']);