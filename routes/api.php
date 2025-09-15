<?php

use App\Http\Controllers\FoodTruckController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StatController;
use Illuminate\Support\Facades\Route;

Route::get('search', SearchController::class)->name('search');
Route::get('recommend/{item}', RecommendationController::class)->name('recommend');
Route::get('stats', StatController::class)->name('stats');

Route::group(['prefix' => 'trucks'], function () {
    Route::get('/', [FoodTruckController::class, 'index'])->name('index');
    Route::get('popular', [FoodTruckController::class, 'popular'])->name('popular');

    Route::group(['prefix' => '{truck}'], function () {
        Route::get('menu', [FoodTruckController::class, 'menu'])->name('menu');
        Route::post('rate', [FoodTruckController::class, 'rate'])->name('rate');
    });
});