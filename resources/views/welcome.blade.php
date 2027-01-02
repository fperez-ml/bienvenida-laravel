{{--
IMPORTANTE: Las plantillas (layouts) se encuentran en el directorio layouts
la referencia a cualquier plantilla especifica será nombre_directorio.nombre_plantilla
Por ejmplo: 'layouts.layout' para el fichero resources/views/layouts/layout.blade.php
--}}
@extends('layouts.layout')

{{-- Establecemos el valor de la "variable" 'title_app' --}}
@section('title_app','Aplicación Demo en Laravel')



<!--
Contenido principal la página de bienvenida
-->

@section('contenido_principal')
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success')  }}
        </div>
    @endif

    <div class="mb-3">
        <h1>Bienvenid@ a la web @yield('title_app')</h1>
        <p>Nos alegra que estés aquí. Este es un espacio pensado para compartir información, descubrir novedades y
            explorar
            contenidos de interés.</p>
        <p>Te invitamos a navegar por nuestras secciones y conocer todo lo que tenemos preparado para ti.</p>
    </div>
    <div class="mb-3">
        <div class="mb-3">
            <h3>Sugerencias realizadas por la comunidad de usuarios</h3>
        </div>
        <div class="mb-3">
            <table
                class="table table-bordered table-hover"
                data-toggle="table" data-search="true" data-show-columns="true"
            >
                <thead>
                <tr class="tr-class-1">
                    <th data-field="id" data-custom-attribute="star">
                        ID
                    </th>
                    <th data-field="title" data-custom-attribute="star">
                        T&iacute;tulo
                    </th>
                    <th data-field="description" data-custom-attribute="star">
                        Descripci&oacute;n
                    </th>
                </tr>
                <tbody>
                @forelse($sugerencias as $sugerencia)
                    <tr id="tr-id-{{ $sugerencia->id }}" class="tr-id-{{ $sugerencia->id }}">
                        <td id="td-id-{{ $sugerencia->id }}" class="td-id-{{ $sugerencia->id }}">
                            <a href=" {{ route('sugerencias.show', [$sugerencia]) }} ">{{ $sugerencia->id }}</a>
                        </td>
                        <td>
                            {{ $sugerencia->title }}
                        </td>
                        <td data-i18n="Description">
                            {{ $sugerencia->description }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No hay sugerencias</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

