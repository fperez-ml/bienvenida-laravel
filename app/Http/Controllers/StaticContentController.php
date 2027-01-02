<?php

namespace App\Http\Controllers;

use App\Models\Sugerencia;
use Illuminate\Http\Request;

/*
 * Este Controlador gestionará todas las rutas "Estáticas", es decir, rutas que muestran contenido HTML que no es
 * persistido en la base de datos ni extraido de una base de datos.
 * */
class StaticContentController extends Controller
{
    public function welcome(){

        /*
         * Recuperamos todos los registros (retrive)
         * IMPORTANTE: por simplicidad, no se aborda traer bloques de registros para paginar
         * */
        $sugerencias = Sugerencia::all();
        return view('welcome', [ 'sugerencias' => $sugerencias ]);
    }

    public function about(){
        return view('about');
    }
}
