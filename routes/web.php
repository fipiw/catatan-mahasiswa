<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatatanController;

Route::get('/', function () {
    return view('home');
});

Route::get('/kelas', function () {
    return "Pemrograman Web Laravel";
});

Route::get('mahasiswa', function(){
    return view('mahasiswa');
});

Route::get('profil', function(){
    return view('profil');
});

Route::get('/catatan', [CatatanController::class, 'index']);
Route::get('/catatan/create', [CatatanController::class,'create']);
Route::post('/catatan', [CatatanController::class, 'store']);
Route::delete('/catatan/{id}', [CatatanController::class, 'destroy']);

Route::get('/catatan/{id}/edit', [CatatanController::class, 'edit']);
Route::put('/catatan/{id}', [CatatanController::class, 'update']);
