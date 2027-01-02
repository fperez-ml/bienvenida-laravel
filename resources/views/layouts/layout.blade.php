<html>
<head>
    <title>App - @yield('title_app')</title>
    <link rel="stylesheet" href="{{ asset('css/app_demo.css')  }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.28.0/dist/bootstrap-table.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.28.0/dist/bootstrap-table.min.js"></script>
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Creamos la sección navegacion basada en el componente Nav de Bootstrap -->
<header>
    <nav class="navbar navbar-expand-lg" style="background-color: #e3f2fd;" data-bs-theme="light">
        <div class="container-fluid">
            <!-- Sección de Logo -->
            <a class="navbar-brand" href="{{ route('welcome') }}">
                <img class="logo" src="{{ asset('img/logo.png') }}">
            </a>

            <!--

            Opciones del menú
            Además usamos la sentencia if ternary para hacer que muestre como active la opción de menú relacionada
            con la ruta de acceso
            -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <!--  La request tiene la ruta home entonces mostramos como activo está opción de menu -->
                        <a class="nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}"  href="{{ route('welcome') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <!--  La request tiene la ruta about entonces mostramos como activo está opción de menu -->
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('sugerencias.create') }}">Sugerencias</a>
                    </li>
                    <li class="nav-item">
                        <!--  La request tiene la ruta about entonces mostramos como activo está opción de menu -->
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Sobre Nosotros</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>


<!-- Contenido principal de la página -->
<main class="container-fluid py-5">
    @yield('contenido_principal')
</main>


<!-- Pie de página siguiendo el estandar HTML5 -->

<footer class="text-center py-4 mt-auto">

    <p class="text-center text-body-secondary">&copy; 2027 @yield('title_app'). Todos los derechos reservados.</p>
    <!-- Nombre de la Aplicación Web definido con la directiva section() -->
    <p class="text-center text-body-secondary">@yield('title_app').</p>
    <p class="text-center text-body-secondary">Proyecto educativo desarrollado con Laravel.</p>
</footer>

</body>
</html>
