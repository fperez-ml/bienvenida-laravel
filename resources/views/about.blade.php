<!--
Extendemos la plantilla layout
 -->
@extends('layouts.layout')

<!-- Establecemos el valor de la "variable" 'title_app' -->
@section('title_app','Aplicación Demo en Laravel')

<!--
Contenido principal sobre nosotros
-->

@section('contenido_principal')
    <header>
        <h1>Sobre Nosotros</h1>
    </header>
    <p>Somos un grupo de estudiantes interesados en el desarrollo de aplicaciones web que compartimos un objetivo común: aprender y mejorar nuestras habilidades utilizando Laravel.</p>
    <p>Este espacio forma parte de nuestro proceso de aprendizaje, donde ponemos en práctica conocimientos de programación, diseño web y gestión de bases de datos.</p>
    <p>A través de este proyecto buscamos experimentar, resolver problemas y desarrollar nuestras competencias trabajando de forma colaborativa.</p>
@endsection
