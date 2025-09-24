<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\searchController;


Route::get('/', function () {
    return view('landing');
});


Route::get('/details', function () {
    return view('detailMarket');
});

Route::group(['prefix' => 'search', 'as' => 'search'], function () {
    Route::post('/market', [App\Http\Controllers\searchController::class, 'market']);
    Route::get('/detail/{id}/{name}', [App\Http\Controllers\searchController::class, 'detail']);
 
    
});

Route::get('search2', [searchController::class, 'index']);

Route::get('autocomplete', [searchController::class, 'autocomplete'])->name('autocomplete');

Route::get('detail/{id}', [App\Http\Controllers\searchController::class, 'detail2']);