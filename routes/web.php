<?php

use App\Http\Controllers\LibroController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Listar libro
Route::get('/libros', [LibroController::class, "index"])->name('libros.index');

// Crear libros
Route::get('/libros/crear', [LibroController::class, "create"])->name('libros.create');

// Guardar libro
Route::post('/libros', [LibroController::class, "store"])->name('libros.store');

// Editar libro
Route::get('/libros/{id}/editar', [LibroController::class, "edit"])->name('libros.edit');

// modificar libro
Route::put('/libros/{id}', [LibroController::class, "update"])->name('libros.update');

// Eliminar libro
Route::delete('/libros/{id}', [LibroController::class, "destroy"])->name('libros.destroy');

// Listar usuarios
Route::get('/usuarios', [UsuarioController::class, "index"])->name('usuarios.index');

// Crear usuarios
Route::get('/usuarios/crear', [UsuarioController::class, "create"])->name('usuarios.create');

// Guardar usuario
Route::post('/usuarios', [UsuarioController::class, "store"])->name('usuarios.store');

// Editar usuario
Route::get('/usuarios/{id}/editar', [UsuarioController::class, "edit"])->name('usuarios.edit');

// Modificar usuario
Route::put('/usuarios/{id}', [UsuarioController::class, "update"])->name('usuarios.update');

// Eliminar usuario
Route::delete('/usuarios/{id}', [UsuarioController::class, "destroy"])->name('usuarios.destroy');
