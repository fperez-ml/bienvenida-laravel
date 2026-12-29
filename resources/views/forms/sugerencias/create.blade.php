@extends('layouts.layout')

@section('title_app', 'Sugerencias')

<!-- Nuestro contenido principal en esta vista será el formulario -->
@section('contenido_principal')

    {{-- Sección para los mensajes resaltados flash messages --}}
    {{-- Validación correcta --}}
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success')  }}
        </div>
    @endif

    {{--
    Validación erronea
    Incluiremos la subvista cuando se produzca un error
    --}}
    @includeWhen($errors->any(),'forms.sugerencias._error')

    {{-- Introducción al formulario --}}
    <div class="mb-3">
        <h3>¡Tu opinión nos importa!</h3>
        <p>Queremos seguir mejorando y tu participación es fundamental para conseguirlo.</p>
        <p>A través de este formulario puedes compartir tus ideas, propuestas y sugerencias. Todas las aportaciones
            serán bienvenidas y nos ayudarán a identificar oportunidades de mejora.</p>
        <p>¡Gracias por dedicar unos minutos a ayudarnos a mejorar!</p>
    </div>
    <hr>
    {{-- Formulario --}}
    <div class="mb-3">
        <h3>Formulario de Sugerencias</h3>
        {{-- IMPORTANTE: Por simplicidad los nombre (atributo name) de los input serán en inglés --}}
        <form method="POST" action="{{ route('sugerencias.store')  }}">

            {{--
            - La directiva @csrf previene sobre ataques Cross-Site Request Forgery.
            - La directiva introdiucirá un input del tipo hidden (oculto) con el token de la sesión temporal generada por
            el servidor.
            - Si no se incluye la directiva obtendremos un error HTTP 419: PAGE EXPIRED

            El siguiente snippet es un ejemplo de lo que se verá en el código HTML renderizado por el servidor:
            <input type="hidden" name="_token" value="BkZZicvfy9WKdnaSa4jGVT3V1UKcbTqWV0J243Bd" autocomplete="off">
            --}}
            @csrf
            <div class="mb-3">
                <label for="title">T&iacute;tulo</label>
                {{--
                El siguiente snippet permite almacenar en las variables de sesión el valor del campo cuando
                se valida el formulario. Permitiendo recuperarlo.
                value="{{ old('title') }}"
                --}}
                <input type="text" name="title" class="form-control" id="title" aria-describedby="emailHelp"
                       placeholder="Facilita un t&iacute;tulo" value="{{ old('title') }}">
                {{-- Error relacionado con el campo --}}
                @error('title')
                <p class="text-danger"> {{ $message }} </p>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description">Descripci&oacute;n</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description')  }}</textarea>
                {{-- Error relacionado con el campo --}}
                @error('description')
                <p class="text-danger"> {{ $message }} </p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
    </div>
    {{-- TODO eliminar este mensaje en futras versiones --}}
    <div class="alert alert-warning" role="alert">
        <p><strong>IMPORTANTE:</strong> Esta versi&oacute;n del formulario se centra en la validaci&oacute;n</p>
        <p><strong>NO ALMACENA DATOS</strong></p>
    </div>
@endsection
