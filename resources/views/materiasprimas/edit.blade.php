@extends("layout")

@section("title", "Edición de Materias Primas")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Edici&oacute;n de Materias Primas</h1>
        <form method="post" action="<?php echo route('materias-primas.update', ['materias_prima' => $materiaprima->id]);?>">
            @csrf
            @method("put")
            <label for="nombre">Nombre del Producto:</label><br/>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre del Producto" value="<?php echo old('nombre') !== null ? old('nombre') : $materiaprima->nombre; ?>"/><br/>
            <label for="precio">Precio:</label><br/>
            <input type="number" id="precio" name="precio" placeholder="Precio" min="1" max="200000" value="<?php echo old('precio') !== null ? old('precio') : $materiaprima->precio_total;?>"/><br/>
            <label for="precioUnitario">Precio Unitario:</label><br/>
            <input type="number" id="precioUnitario" name="precioUnitario" placeholder="Precio Unitario" min="1" max="200000" value="<?php echo old('precioUnitario') !== null ? old('precioUnitario') : $materiaprima->precio_unitario;?>"/><br/>
            <br/><input type="submit" class="btn btn-primary" value="Actualizar Materia Prima"/>
        </form>
@endsection
    </div>
</div>


