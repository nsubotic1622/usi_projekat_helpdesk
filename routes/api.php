<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('tickets', App\Http\Controllers\Api\TicketController::class);
Route::apiResource('tickets', App\Http\Controllers\Api\TicketController::class)->names('api.tickets');
