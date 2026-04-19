<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactoController;

/* HOME */
Route::get('/', function () {
    return view('home');
});

/* FORMULARIO */
Route::get('/contacto', function () {
    return view('contacto');
});

/* GUARDAR */
Route::post('/enviar', [ContactoController::class, 'store']);

/* LISTAR */
Route::get('/ver-contactos', function () {
    $contactos = \App\Models\Contacto::all();
    return view('ver-contactos', compact('contactos'));
});


/* ELIMINAR */
Route::delete('/contactos/{id}', [ContactoController::class, 'destroy']);

