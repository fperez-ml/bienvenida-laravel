<div class="alert alert-danger" role="alert">
    <b>Hay los siguientes errores en el formulario de Sugerencias:</b>
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
</div>
