<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/*
 * Este Controlador gestionará todas las rutas "Estáticas", es decir, rutas que muestran contenido HTML que no es
 * persistido en la base de datos ni extraido de una base de datos.
 * */
class StaticContentController extends Controller
{
    public function welcome(){
        return view('welcome');
    }

    public function about(){
        return view('about');
    }
}
