@extends('layouts.layout')

@section('title_app', 'Aplicación Demo en Laravel. Sugerencias')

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

    {{-- Formulario --}}
    <div class="mb-3">
        <h3>Actualizaci&oacute;n de Sugerencia</h3>
        {{--
        Enviamos hacemos submit -> sugerencias.update y necesitamos pasar $sugerencia->id
        IMPORTANTE: Los formularios HTML solo adminten method=GET|POST y necesitamos HTTP request PUT|PATCH
        --}}
        <form method="POST" action="{{ route('sugerencias.update', ['sugerencia' => $sugerencia->id])  }}">

            {{--
            - La directiva @csrf previene sobre ataques Cross-Site Request Forgery.
            - La directiva introdiucirá un input del tipo hidden (oculto) con el token de la sesión temporal generada por
            el servidor.
            - Si no se incluye la directiva obtendremos un error HTTP 419: PAGE EXPIRED

            El siguiente snippet es un ejemplo de lo que se verá en el código HTML renderizado por el servidor:
            <input type="hidden" name="_token" value="BkZZicvfy9WKdnaSa4jGVT3V1UKcbTqWV0J243Bd" autocomplete="off">
            --}}
            @csrf
            {{--
            La directiva @method de Laravel permite a un formulario HTML hacer request del tipo PUT|PATCH
            Esto es conocido como 'Method Spoofing'
            Más información, https://laravel.com/php/docs/blade#method-field
            --}}
            @method('PUT')
            <div class="mb-3 row">
                <label class="col-sm-1 col-form-label" for="id"><strong>ID:</strong></label>
                {{--
                El siguiente snippet permite almacenar en las variables de sesión el valor del campo cuando
                se valida el formulario. Permitiendo recuperarlo.
                value="{{ old('title') }}"
                --}}
                <div class="col">
                        <input type="text" readonly name="id" class="form-control-plaintext" id="id"
                               aria-describedby="emailHelp"
                               placeholder="Facilita un t&iacute;tulo" value="{{ $sugerencia->id }}">
                </div>
            </div>
            <div class="mb-3">
                <label for="title">T&iacute;tulo</label>
                {{--
                El siguiente snippet permite almacenar en las variables de sesión el valor del campo cuando
                se valida el formulario. Permitiendo recuperarlo. Así como los valores recuperados de la base de datos
                value="{{  old('title', $sugerencia->title)  }}"
                --}}
                <input type="text" name="title" class="form-control" id="title" aria-describedby="emailHelp"
                       placeholder="Facilita un t&iacute;tulo" value="{{ old('title', $sugerencia->title)  }}">
                {{-- Error relacionado con el campo --}}
                @error('title')
                <p class="text-danger"> {{ $message }} </p>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description">Descripci&oacute;n</label>

                <textarea class="form-control" id="description" name="description"
                          rows="3" minlength="100">{{ old('description', $sugerencia->description)  }}</textarea>
                {{-- Error relacionado con el campo --}}
                @error('description')
                <p class="text-danger"> {{ $message }} </p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('welcome') }}" class="btn btn-secondary active" role="button"
               aria-pressed="true">Cancelar</a>
        </form>
    </div>
@endsection
