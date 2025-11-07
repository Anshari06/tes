<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\HitungController;

Route::get('/', function () {
    return view('Home', ['owner' => 'Alex']);
});


Route::get('/about', function () {
    return view('about', ['owner' => 'Alex']);
})->name('about');

// POST route for processing the hitung form
Route::post('/hitung', [HitungController::class, 'hitung'])->name('hitung');
Route::post('/rupiah-to-number', [HitungController::class, 'rupiahToNumber'])->name('rupiah.to.number');

// helper wrappers
Route::post('/generate-random', [HitungController::class, 'generateRandom'])->name('generate.random');
Route::post('/get-token', [HitungController::class, 'getToken'])->name('get.token');
Route::post('/send-telegram', [HitungController::class, 'sendTelegram'])->name('send.telegram');



Route::get('/login', function () {
    return view('Login');
});


// CRUD Routes untuk Barang
Route::resource('barang', BarangController::class);
