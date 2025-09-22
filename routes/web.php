<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('landing');
});


Route::get('/details', function () {
    return view('detailMarket');
});

Route::group(['prefix'=>'search','as'=>'search'],function(){
    Route::post('/market', [App\Http\Controllers\searchController::class, 'market']);
    Route::post('/market22', [App\Http\Controllers\searchController::class, 'market']);
    Route::post('/detail', [App\Http\Controllers\searchController::class, 'detail']);
});