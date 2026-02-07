<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApiFetchController;

Route::get('/', function () {
    return redirect()->route('users.index');
});

Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('users.index');
    Route::get('/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/data/fetch', [UserController::class, 'fetchData'])->name('users.fetch');
});

Route::prefix('api')->group(function () {
    Route::post('/fetch-data', [ApiFetchController::class, 'startFetching']);
    Route::get('/fetch-progress', [ApiFetchController::class, 'checkProgress']);
});


Route::get('/fetch-data', function () {
    return view('fetch-data');
})->name('fetch.data');