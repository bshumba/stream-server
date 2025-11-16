<?php

use App\Http\Controllers\Api\StreamController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/stream/create', [StreamController::class, 'createStream']);
Route::post('/stream/start', [StreamController::class, 'start']);
Route::post('/stream/stop', [StreamController::class, 'stop']);
Route::get('/stream', [StreamController::class, 'index']);
