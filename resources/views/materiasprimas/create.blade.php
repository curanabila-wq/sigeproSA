@extends("layout")

{{-- Define el título que se mostrará en la pestaña del navegador --}}
@section("title", "Alta de Materias Primas")

{{-- Define el contenido principal que se insertará en el @yield('contenido') del layout --}}
@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
 <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Alta de Materias Primas</h1>
        <form method="post" action="<?php echo route('materias-primas.store');?>">
            @csrf
            <label for="nombre">Nombre del Producto:</label><br/>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre del Producto" value=""/><br/>
            <label for="precio">Precio:</label><br/>
            <input type="number" id="precio" name="precio" placeholder="Precio" value="" min="1" max="200000"/><br/>
            <label for="precioUnitario">Precio Unitario:</label><br/>
            <input type="number" id="precioUnitario" name="precioUnitario" placeholder="Precio Unitario" value="" min="1" max="200000"/><br/>
            <br/><input type="submit" class="btn btn-primary" value="Agregar Materia Prima"/>
        </form>
@endsection
    </div>
</div>

