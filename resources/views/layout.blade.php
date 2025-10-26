<html lang="es">
    <head>
        <title>@yield("title", "Inicio")</title>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite(
        [
        'resources/saas/app.scss',
        'resources/js/app.js',
        'resources/css/app.css',
        ])
    </head>
    <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">      {{-- aqui en el data-bs-theme puse el tema de la barra, en este caso oscuro --}}
                        <div class="container-fluid">
                            <a class="navbar-brand" href="{{ route('menu') }}">     {{-- aqui puse el link del menu que eh creado --}}

                                <img src="https://e7.pngegg.com/pngimages/327/195/png-clipart-computer-icons-gear-options-icon-logo-silhouette.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top"> Menu de opciones
                            </a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                    <li class="nav-item">
                                        <a class="nav-link active" aria-current="page" href="{{ route('productos.index') }}">Productos</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('materias-primas.index') }}">Materias Primas</a>
                                    </li>
                                   <li class="nav-item">
                                        <a class="nav-link" href="{{ route('manos-obra.index') }}">Manos Obras</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link disabled" aria-disabled="true">Deshabilitado</a>
                                    </li>
                                </ul>
                                <form class="d-flex" role="search">
                                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                                    <button class="btn btn-outline-success" type="submit">Search</button>
                                </form>
                            </div>
                        </div>
                    </nav>
            <div class="row">
                <div class="col">
                    <main>
                        @yield("contenido")
                    </main>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <footer>

                    </footer>
                </div>
            </div>
    {{-- elimine las anteriores clases de contenedores, ya que limitaba el tamaño de la barra de navegacion, 
    y lo hacia todo mas centrado, por que la clase container lo que provoca es que simplemente las cosas esten reducidas --}}
    </body>
</html>