<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

// Resource pakai nim sebagai parameter
Route::resource('mahasiswa', MahasiswaController::class)
     ->parameters(['mahasiswa' => 'nim']);
