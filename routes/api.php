<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\simgos\regOnlineController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::middleware('auth:sanctum')->group( function () {
//     Route::get('/', ProductController::class);
// });

// REST API ANTRIAN
    Route::get('antrian/poli/{POLI}/{TGL}/belumdilayani', [regOnlineController::class, 'getAntrianPoliBelumDilayani'])->name('getAntrian.poli.belumdilayani');
    Route::get('antrian/poli/{POLI}/{TGL}/dipanggil', [regOnlineController::class, 'getAntrianPoliDipanggil'])->name('getAntrian.poli.dipanggil');
    Route::get('antrian/poli/{POLI}/{TGL}/selesaidilayani', [regOnlineController::class, 'getAntrianPoliSelesaiDilayani'])->name('getAntrian.poli.selesaidilayani');
