<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\simgos\antreanController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::middleware('auth:sanctum')->group( function () {
//     Route::get('/', ProductController::class);
// });

// REST API ANTRIAN
    Route::get('antrian/poli/{POLI}/{TGL}/belumdilayani', [antreanController::class, 'getAntrianPoliBelumDilayani'])->name('getAntrian.poli.belumdilayani');
    Route::get('antrian/poli/{POLI}/{TGL}/dipanggil', [antreanController::class, 'getAntrianPoliDipanggil'])->name('getAntrian.poli.dipanggil');
    Route::get('antrian/poli/{POLI}/{TGL}/selesaidilayani', [antreanController::class, 'getAntrianPoliSelesaiDilayani'])->name('getAntrian.poli.selesaidilayani');
