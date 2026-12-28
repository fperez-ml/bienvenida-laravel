<!--
IMPORTANTE: Las plantillas (layouts) se encuentran en el directorio layouts
la referencia a cualquier plantilla especifica será nombre_directorio.nombre_plantilla
Por ejmplo: 'layouts.layout' para el fichero resources/views/layouts/layout.blade.php
 -->
@extends('layouts.layout')

<!-- Establecemos el valor de la "variable" 'title_app' -->
@section('title_app','Aplicación Demo en Laravel')



<!--
Contenido principal la página de bienvenida
-->

@section('contenido_principal')
    <header>
        <h1>Bienvenid@ a la web @yield('title_app')</h1>
    </header>
    <p>Nos alegra que estés aquí. Este es un espacio pensado para compartir información, descubrir novedades y explorar contenidos de interés.</p>
    <p>Te invitamos a navegar por nuestras secciones y conocer todo lo que tenemos preparado para ti.</p>
@endsection

