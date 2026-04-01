<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Route as RoutingRoute;

Route::get('/', function () {
    return view('Login');
});

Route::get('/Login',[AuthController::class, 'Login']);
Route::get('/Regist', [AuthController::class, 'Regist']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/masuk', [AuthController::class, 'masuk']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::post('/buku', [BukuController ::class, 'store']);

    Route::get('/buku',[BukuController ::class, 'index']);
    Route::get('/buku/create', [BukuController ::class, 'create']);
    Route::post('/buku/store', [BukuController ::class, 'store']);
    Route::get('/buku/{buku:id}/edit', [BukuController ::class, 'edit']);
    Route::put('/buku/{buku:id}', [BukuController ::class, 'update']);
    Route::delete('/buku/{buku:id}', [BukuController ::class, 'destroy']);
