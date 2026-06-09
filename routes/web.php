<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Api\PublicScreeningController;

Route::get('/', function () {
    return view('frontpage');
});

Route::post('/json/login', [PublicScreeningController::class, 'login']);
Route::post('/json/register', [PublicScreeningController::class, 'register']);
Route::post('/json/logout', [PublicScreeningController::class, 'logout']);
Route::get('/json/user', [PublicScreeningController::class, 'user']);
Route::get('/json/pertanyaan', [PublicScreeningController::class, 'pertanyaan']);
Route::post('/json/penduduk', [PublicScreeningController::class, 'storePenduduk']);
Route::post('/json/skrining', [PublicScreeningController::class, 'storeSkrining']);
Route::get('/json/riwayat', [PublicScreeningController::class, 'riwayat'])->middleware('auth');

Auth::routes();
