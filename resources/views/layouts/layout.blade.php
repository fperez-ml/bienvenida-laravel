<html>
<head>
    <title>App - @yield('title_app')</title>
</head>
<body>

<!-- Creamos la sección navegacion basada en el componente Nav de Bootstrap -->
<nav>
    <ul>
        <li >
            <a href="{{ route('welcome') }}">Inicio</a>
        </li>
        <li>
            <a href="{{ route('about') }}">Sobre Nosotros</a>
        </li>
    </ul>
</nav>


<!-- Contenido principal de la página -->
<main>
    @yield('contenido_principal')
</main>

<hr>
<p><strong>IMPORTANTE</strong> Por simplicidad este ejemplo no incluye HOJA DE ESTILO</p>

<hr>
<!-- Pie de página siguiendo el estandar HTML5 -->
<footer class="bg-neutral-primary-soft rounded-base shadow-xs border border-default m-4">
    <p>&copy; 2027 @yield('title_app'). Todos los derechos reservados.</p>
    <p>Aplicación web @yield('title_app').</p>
    <p>Proyecto educativo desarrollado con Laravel.</p>
</footer>

</body>
</html>
