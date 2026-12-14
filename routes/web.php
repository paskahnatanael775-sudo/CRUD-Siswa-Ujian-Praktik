
<?php

use App\Http\Controllers\MajorController;
use Illuminate\Support\Facades\Route;

// start siswa
Route::get('/', [MajorController::class, 'index']);

Route::get('/siswa', [MajorController::class, 'index']);
Route::get('/siswa/edit/{major}', [MajorController::class, 'edit']);
Route::put('/siswa/edit/{major}', [MajorController::class, 'update']);
Route::get('/siswa/tambah', [MajorController::class, 'create']);
Route::post('/siswa', [MajorController::class, 'store']);
Route::delete('/siswa/{major}', [MajorController::class, 'destroy']);
Route::get('/siswa/detail/{id}', [MajorController::class, 'show']);

// end siswa
