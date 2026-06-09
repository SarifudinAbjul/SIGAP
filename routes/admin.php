<?php

use Illuminate\Support\Facades\Route;

Route::group(
    ['middleware' => ['auth']],
    function () {
        Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
        
        Route::get('penduduk', [App\Http\Controllers\PendudukController::class, 'index'])->name('penduduk.index');
        Route::get('pertanyaan-skrining', [App\Http\Controllers\PertanyaanSkriningController::class, 'index'])->name('pertanyaan-skrining.index');
        Route::get('skrining', [App\Http\Controllers\SkriningController::class, 'index'])->name('skrining.index');

        Route::resource('roles', App\Http\Controllers\RoleController::class);
        Route::resource('users', App\Http\Controllers\UserController::class);
    }
);
