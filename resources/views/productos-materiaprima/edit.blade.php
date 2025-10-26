@extends("layout")

@section("title", "Edición de Materias Primas")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Edici&oacute;n de Asociación de Materia Prima</h1>
        <h2><?php echo $producto->nombre;?></h2>
        <form method="post" action="<?php echo route('productos-materiaprima.update', ['productos_materiaprima' => $productoMateriaPrima->id]);?>">
            @csrf
            @method("put")
            <label for="nombre">Materia Prima:</label><br/>
            <input type="text" id="nombre" name="nombre" value="<?php echo $materiaPrima->nombre; ?>" readonly="readonly"/><br/>
            <label for="cantidad">Cantidad:</label><br/>
            <input type="number" id="cantidad" name="cantidad" placeholder="Cantidad" min="1" max="200000" value="<?php echo old('cantidad') !== null ? old('cantidad') : $productoMateriaPrima->cantidad;?>"/><br/>
            <input type="submit" value="Actualizar Asociación"/>
        </form> 
@endsection
    </div>
</div>


