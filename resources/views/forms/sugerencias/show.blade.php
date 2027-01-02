@extends('layouts.layout')

@section('title_app','Aplicación Demo en Laravel')

@section('contenido_principal')
    {{-- Sección para los mensajes resaltados flash messages --}}
    {{-- Validación correcta --}}
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success')  }}
        </div>
    @endif

    <div class="mb-3">
        <div class="mb-3">
            <h3>Sugerencia id: {{ $sugerencia->id }}</h3>
        </div>
        <div class="mb-3">
            <h4>T&iacutetulo</h4>
            <p>{{ $sugerencia->title }}</p>
        </div>
        <div class="mb-3">
            <h4>Descripci&oacuten</h4>
            <textarea class="form-control" id="description" readonly name="description"
                      rows="5">{{ $sugerencia->description }}</textarea>
        </div>
        <a href="{{ route('sugerencias.edit', ['sugerencia' => $sugerencia->id]) }}"
           class="btn btn-primary btn-lg active" role="button" aria-pressed="true">Editar</a>
        <a href="#" class="btn btn-secondary btn-lg btn-outline-danger active" role="button" aria-pressed="true">Borrar</a>
        @if(session('success'))
            <a href="{{ route('welcome') }}" class="btn btn-secondary btn-lg active" role="button" aria-pressed="true">Inicio</a>
        @else

            <a href="{{ route('welcome') }}" class="btn btn-secondary btn-lg active" role="button" aria-pressed="true">Cancelar</a>
        @endif
    </div>
@endsection
