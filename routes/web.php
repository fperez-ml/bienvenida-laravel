<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

# Por simplicidad mantenemos la nomenclatura en inglés de las páginas webs
# Además, definimos nombre para las rutas para pdoer ser referenciadas en las plantillas

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/about', function () {
    return view('about');
})->name('about');

// FORMULARIOS
/*
 * Ruta para el formulario para crear un comentario o sugerencia
 * IMPORTANTE: Con el fin de poder gestionar más de un formlario creamos la estructura resources/views/forms con el fin
 * de que en un futuro se pueda agregar más formularios
 * */
Route::get('/sugerencias/create', function () {
    // Esta ruta nos lleva al formulario de sugerenicas
    // La ruta sigue la convención RESTful /<recurso_en_plural>/<acción>
    return view('forms.sugerencias.create');
})->name('forms.sugerencias.create');

/*
 * IMPORTANTE: La práctica habitual para routas con verbo post es /<recurso_en_plural>, aunque el nombre/alias de
 * la ruta será <recurso_en_plural>.store con la intención de persistir en una base de datos
 *
 * Inyectamos la clase Request mediante el parametro $request
 * Esto nos permite acceder a los parametros de la Request tipo POST para validarlos.
 * IMPORTANTE: No existe una forma única de obtener los parámetros de una request que no serán cubiertos en el curso
 * */
Route::post('/sugerencias', function (Request $request) {

    /*
     * Validación de los datos enviados por el formulario mediante el metodo validate
     * Las validaciones del ejemplo son:
     * title -> obligatorio
     * Descripción -> obligatorio y mínimo 100 caracteres
     *
     * IMPORTANTE: Por último si la vadiación no es satisfactoria entonces NO se ejecuta la redirección con
     * el Flashing Message
     *
     * Más información, https://laravel.com/php/docs/validation#available-validation-rules
     * */
    $request->validate(
        [
            'title' => 'required',
            'description' => ['required', 'min:100'],
        ]
    );
    /*
     * IMPORTANTE: Si la vadiación no es satisfactoria entonces NO se ejecuta el siguiente código con la redirección
     * y el Flashing Message
     * */

    /*
     * IMPORTANTE: En esta versión del código NO se persitirán datos, luego redirigimos al propio formulario
     *
     * */
    //TODO: Borrar comentario y refactorizar la ruta en la futura versión con persitencia en base de datos
    return redirect()
        ->route('forms.sugerencias.create')
        /*
         * Este metodo nos permite incluir mensajes resaltados (Flashing Message) asociado a una variable de sesión
         * en nuestro ejemplo la variable será 'success'
         * Este mensaje solo está disponoble mediante la sesión temporal está activa.
         * Si el usuario refresca la página desaparecerá
         * */
        ->with('success', '¡Sugerencia enviada! ' .
        'Título: ' . $request->input('title') .
        ' Descripción: ' . $request->input('description'));

})->name('sugerencias.store');
