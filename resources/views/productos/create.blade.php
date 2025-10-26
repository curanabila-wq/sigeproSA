{{-- Esta vista hereda la estructura base del archivo "layout.blade.php" --}}
@extends("layout")

{{-- Define el título que se mostrará en la pestaña del navegador --}}
@section("title", "Alta de Productos")

{{-- Define el contenido principal que se insertará en el @yield('contenido') del layout --}}
@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}

    {{-- Título visible en la página --}}
    <h1>Alta de Productos</h1>
    {{-- Formulario para agregar un nuevo producto.
         el method="POST" indica que se enviara datos a algun servidor
         el action llama a la ruta nombrada "productos.store"--}}
        <form method="post" action="<?php echo route('productos.store');?>">
        
        {{-- Esto es un token de seguridad que Laravel exige para cualquier formulario POST --}}
        @csrf
        {{--el mb-3, sirve para dar espacio a los elementos, es decir mb-1 hace que el margen sea chico, el mb-3 seria margen medio y mb-5 seria margen grande --}}
        <div class="mb-1">
        {{-- tanto form-label y form-control son clases de bootstrap en donde este, intenta darle un estilo unico a cada uno --}}
            <label for="nombre" class="form-label">Nombre:</label>
            <input type="text" class="form-control" id="nombre" name="nombre"
                   placeholder="Nombre del Producto" value=""/>
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio:</label>
            <input type="number" class="form-control" id="precio" name="precio"
                   placeholder="Precio" value="" min="1" max="200000"/>
        </div>

        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="Agregar Producto"/>
        </div>
    </form>

{{-- Aqui se cierra la seccion de todo el contenido --}}
@endsection
        </div>
</div>
