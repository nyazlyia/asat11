<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/locations', App\Http\Controllers\LocationsContoller::class);
Route::resource('/transactions', App\Http\Controllers\TransactionsContoller::class);
Route::post('/transactions/exit', [App\Http\Controllers\TransactionsContoller::class, 'exitVehicle'])->name('transactions.exit');
Route::resource('/vehicle', App\Http\Controllers\VehicleContoller::class);