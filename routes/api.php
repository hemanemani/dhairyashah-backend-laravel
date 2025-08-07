<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UploadController;


Route::post('/login', [AuthController::class, 'login']);

Route::get('/home', [SiteSettingController::class, 'home']);
Route::post('/messages', [SiteSettingController::class, 'store']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [SiteSettingController::class, 'index']);
    Route::put('/profile', [SiteSettingController::class, 'update']);
    Route::apiResource('messages', MessageController::class);
    Route::get('/images', [UploadController::class, 'index']);
    Route::delete('/images/{filename}', [UploadController::class, 'destroy']);

});