<html>
<head>
    <title>App - @yield('title_app')</title>
    <link rel="stylesheet" href="{{ asset('css/app_demo.css')  }}">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Creamos la sección navegacion basada en el componente Nav de Bootstrap -->
<header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <!-- Sección de Logo -->
            <a class="navbar-brand" href="{{ route('welcome') }}">
                <img class="logo" src="{{ asset('img/logo.png') }}">
            </a>

            <!-- Opciones del menú -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('welcome') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">Sobre Nosotros</a>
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

<!-- <footer class="container-fluid py-3 my-4"> -->
<footer class="text-center py-4 mt-auto">

    <p class="text-center text-body-secondary">&copy; 2027 @yield('title_app'). Todos los derechos reservados.</p>
    <p class="text-center text-body-secondary">Aplicación web @yield('title_app').</p>
    <p class="text-center text-body-secondary">Proyecto educativo desarrollado con Laravel.</p>
</footer>

</body>
</html>
