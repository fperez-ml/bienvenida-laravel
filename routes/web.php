<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaticContentController;
use App\Http\Controllers\SugerenciasController;

/*
 * El controlador StaticContentController gestionará la lógica las rutas del contenido "Estático", es decir, que no
 * se almacena en la base de datos
 * */
Route::get('/', [StaticContentController::class, 'welcome'])->name('welcome');
Route::get('/about', [StaticContentController::class, 'about'])->name('about');


// FORMULARIOS
/*
 * El controlador SugerenciasController vinculará todas las rutas relacionadas con las operaciones CRUD. Sin embargo,
 * para esta aplicación solo es necesario las rutas create y store
 * */
Route::resource('sugerencias', SugerenciasController::class)->only(['create', 'store']);
