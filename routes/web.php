<?php

use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistroController::class, 'index'])->name('registros.index');
Route::post('/registros', [RegistroController::class, 'store'])->name('registros.store');
Route::get('/registros/{registro}/descargar', [RegistroController::class, 'download'])->name('registros.download');
Route::get('/registros/descargar-todos', [RegistroController::class, 'downloadAll'])->name('registros.download-all');
Route::delete('/registros/{registro}', [RegistroController::class, 'destroy'])->name('registros.destroy');
