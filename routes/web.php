<?php

use Illuminate\Support\Facades\Route;

# Por simplicidad mantenemos la nomenclatura en inglés de las páginas webs
# Además, definimos nombre para las rutas para pdoer ser referenciadas en las plantillas

Route::get('/', function () {
    return view('welcome');
})->name('welcome'); # <---- Definimos los nombres de la ruta mediante el método name

Route::get('/about', function () {
    return view('about');
})->name('about'); # <---- Definimos los nombres de la ruta mediante el método name
