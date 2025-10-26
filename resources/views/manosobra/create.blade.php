@extends("layout")

{{-- Define el título que se mostrará en la pestaña del navegador --}}
@section("title", "Alta de Mano de obras")

{{-- Define el contenido principal que se insertará en el @yield('contenido') del layout --}}
@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
 <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Alta de Tipos de Manos de Obra</h1>
        <form method="post" action="<?php echo route('manos-obra.store');?>">
            @csrf
            <label for="nombre">Nombre del Tipo de Mano de Obra:</label><br/>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre del Producto" value=""/><br/>
            <label for="precio">Precio por Hora:</label><br/>
            <input type="number" id="precio" name="precio" placeholder="Precio" value="" min="1" max="200000"/><br/>
            <br/><input type="submit" class="btn btn-primary" value="Agregar Tipo de Mano de Obra"/>
        </form>
@endsection
    </div>
</div>

