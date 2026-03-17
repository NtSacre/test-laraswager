<?php

use App\Http\Controllers\TodoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('users', UserController::class);
Route::apiResource('todos', TodoController::class);
Route::get('documentation', function () {
    return view('api-docs.index');
});
