<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;


Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');
Route::post('/libros/guardar', [LibroController::class, 'guardar'])->name('libros.guardar');
Route::delete('/libros/{id}', [LibroController::class, 'eliminar'])->name('libros.eliminar');

Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');

Route::get('/', function () {
    return view('welcome');
});
