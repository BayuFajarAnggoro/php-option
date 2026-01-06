<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IteneraryController;

Route::prefix('Itenerary')->group(function () {
    Route::get('/', [IteneraryController::class, 'index']);
    Route::get('/detail', [IteneraryController::class, 'detail']);
    Route::get('/current', [IteneraryController::class, 'current']);
    Route::post('/batch', [IteneraryController::class, 'batch']);
    Route::post('/', [IteneraryController::class, 'store']);
    Route::put('/', [IteneraryController::class, 'update']);
    Route::delete('/', [IteneraryController::class, 'destroy']);
});

use App\Http\Controllers\Api\JamaahController;

Route::prefix('Jamaah')->group(function () {
    Route::get('/paid/{IDPerson}', [JamaahController::class, 'paid']);
    Route::get('/paidall', [JamaahController::class, 'paidall']);
    Route::get('/person/{IDPerson}', [JamaahController::class, 'person']);
    Route::get('/history/{IDPerson}', [JamaahController::class, 'history']);
    Route::get('/historyagen/{IDPerson}', [JamaahController::class, 'historyagen']);
    Route::get('/paket', [JamaahController::class, 'paket']);
    Route::get('/detail', [JamaahController::class, 'detail']);
    Route::post('/', [JamaahController::class, 'index']);
    Route::post('/dokumen', [JamaahController::class, 'dokumen']);
    Route::put('/', [JamaahController::class, 'update']);
    Route::put('/alert', [JamaahController::class, 'alert']);
    Route::post('/testimoni', [JamaahController::class, 'testimoni']);
});

use App\Http\Controllers\Api\PersonController;

Route::prefix('Person')->group(function () {
    Route::get('/detail/{IDPerson}', [PersonController::class, 'detail']);
    Route::put('/', [PersonController::class, 'update']);
    Route::put('/hapus', [PersonController::class, 'hapus']);
    Route::post('/', [PersonController::class, 'store']);
    Route::get('/login', [PersonController::class, 'login']);
    Route::post('/verifikasi', [PersonController::class, 'verifikasi']);
    Route::post('/forgotpass', [PersonController::class, 'forgotpass']);
    Route::put('/password', [PersonController::class, 'password']);
    Route::post('/photo', [PersonController::class, 'photo']);
});
