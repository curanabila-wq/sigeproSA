@extends("layout")

@section("title", "Edición de Mano de Obra")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Edici&oacute;n de Tipos de Manos de Obra</h1>
        <form method="post" action="<?php echo route('manos-obra.update', ['manos_obra' => $manoobra->id]);?>">
            @csrf
            @method("put")
            <label for="nombre">Nombre del Tipo de Mano de Obra:</label><br/>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre del Producto" value="<?php echo old('nombre') !== null ? old('nombre') : $manoobra->nombre; ?>"/><br/>
            <label for="precio">Precio por Hora:</label><br/>
            <input type="number" id="precio" name="precio" placeholder="Precio" min="1" max="200000" value="<?php echo old('precio') !== null ? old('precio') : $manoobra->precio_hora;?>"/><br/>
            <br/><input type="submit" class="btn btn-primary" value="Actualizar Tipo de Mano de Obra"/>
        </form>
@endsection
    </div>
</div>

