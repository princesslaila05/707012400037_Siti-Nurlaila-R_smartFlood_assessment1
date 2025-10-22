<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return 'Selamat Datang di SmartFlood Bandung – Sistem Peringatan Dini Banjir
Berbasis IoT';
})->name('home.page');

Route::get('/sensor', [SensorController::class, 'sensor']);
Route:: post('/hasil-sensor', [SensorController::class, 'hasil-sensor']);
Route::get('/tentang', [SensorController::class, 'tentang']);