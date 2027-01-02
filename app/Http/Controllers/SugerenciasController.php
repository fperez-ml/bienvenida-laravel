<?php

namespace App\Http\Controllers;

use App\Models\Sugerencia;
use Illuminate\Http\Request;

/*
 * TODO refacotorizar los metodos para usar https://laravel.com/php/docs/routing#route-model-binding.
 * Por simplicidad pedagógica esta versión no lo implementa, ya que route-mode-binding consulta la base de datos
 * mediante un proceso background
 * */


class SugerenciasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('forms.sugerencias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /*
         * TODO refactorizar validaciones mediante la creación de un Form Requests
         * Más información, https://laravel.com/php/docs/validation#creating-form-requests
         * php artisan make:request SugerenciaFormRequest
         *
         * NOTA: este formulario es similar en crear y update
         * */
        $request->validate(
            [
                'title' => 'required',
                'description' => ['required', 'min:100'],
            ]
        );

        /*
         * Creamos un objeto sugerencia
         *
         * TODO refactorizar la creación del objeto mediante Asignación masiva Mass Assignment
         *
         * $sugerencia = Sugerencia::create(
         *  'title' => $request->input('title');
         *  'description' => $request->input('description');
         * );
         *
         * */


        $sugerencia = new Sugerencia();

        $sugerencia->title = $request->input('title');
        $sugerencia->description = $request->input('description');

        /*
         * Persistimos el objeto en la base de datos
         * */
        $sugerencia->save();

        /*
         * Por simplicidad en el proceso de debug.
         * Modificamos el mensaje para tomar los valores de los atributos del objeto sugerencia
         * */
        return redirect()
            ->route('sugerencias.create')
            ->with('success', '¡Sugerencia enviada! ' .
                'Título: ' . $sugerencia->title .
                ' Descripción: ' . $sugerencia->description);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sugerencia = Sugerencia::where('id', $id)->firstOrFail();
        return view('forms.sugerencias.show', ['sugerencia' => $sugerencia]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        /*
         * El objetivo de esta acción es renderizar un formulario para editar un post
         *
         * */
        return view('forms.sugerencias.edit', ['sugerencia' => Sugerencia::where('id', $id)->firstOrFail()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        /*
         * Mantenemos las mismas validaciones que para crear una nueva sugerencia
         * */
        $request->validate(
            [
                'title' => 'required',
                'description' => ['required', 'min:100'],
            ]
        );

        /*
         * Recuperamos la sugerencia de la base de datos
         * IMPORTANTE: Es necesario recuperarlo ya que existe una probabilidad de que otro usuario la haya borrado
         * */

        $sugerencia = Sugerencia::findOrFail($id);

        /*
         * Actualizamos los datos de la sugerencias con los valores obtenidos del formulario
         * */
        $sugerencia->title = $request->input('title');
        $sugerencia->description = $request->input('description');

        /*
         * Actualizamos el registro mediante `save()`
         * */
        $sugerencia->save();

        return redirect()
            ->route('sugerencias.show', ['sugerencia' => $sugerencia->id])
            ->with('success', 'Sugerencia actualizada!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        /*
        * Recuperamos la sugerencia de la base de datos
        * IMPORTANTE: Es necesario recuperarlo ya que existe una probabilidad de que otro usuario la haya borrado
        * */
        $sugerencia = Sugerencia::findOrFail($id);
        /*
         * El metodo `delete()` borrará permanentemente de la baes de datos la sugerencia
         * */
        $sugerencia->delete();

        return redirect()
            ->route('welcome')
            ->with('success', 'Sugerencia con ID: '. $id . ' eliminada!');
    }
}
