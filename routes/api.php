<?php

use App\Http\Controllers\ApiGatewayController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hola', function () {
    return response()->json(['message' => 'Hola desde Gateway']);
});

Route::any('{service}/{path?}', [ApiGatewayController::class, 'handle'])
    ->where('path', '.*');
