<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AdvertController;
use App\Http\Controllers\QueueController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['prefix' => 'advert', 'middleware' => 'auth',], function () {
    Route::get('index', [AdvertController::class, 'index'])->name('advert.index');
});

Route::group(['prefix' => 'queue', 'middleware' => 'auth',], function () {
    Route::post('set', [QueueController::class, 'set'])->name('queue.set-queue');
    Route::post('unset', [QueueController::class, 'unset'])->name('queue.unset-queue');
});