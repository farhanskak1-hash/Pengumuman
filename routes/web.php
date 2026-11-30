<?php

use App\Http\Controllers\PengumumanController;
use App\Http\Middleware\NoStoreResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', [PengumumanController::class, 'index'])
    ->name('pencarian.index');

Route::post('/cari', [PengumumanController::class, 'cari'])
    ->middleware('throttle:cari-npm')
    ->name('pencarian.cari');

Route::get('/hasil', [PengumumanController::class, 'hasil'])
    ->middleware(NoStoreResponse::class)
    ->name('hasil.show');

Route::post('/kembali', [PengumumanController::class, 'kembali'])
    ->name('hasil.kembali');
