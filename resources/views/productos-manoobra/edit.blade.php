@extends("layout")

@section("title", "Edición de Asociacion de Manos de Obra")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Edici&oacute;n de Asociación de Manos de Obra</h1>
        <h2><?php echo $producto->nombre;?></h2>
        <form method="post" action="<?php echo route('productos-manoobra.update', ['productos_manoobra' => $productoManoObra->id]);?>">
            @csrf
            @method("put")
            <label for="nombre">Mano de Obra:</label><br/>
            <input type="text" id="nombre" name="nombre" value="<?php echo $manoObra->nombre; ?>" readonly="readonly"/><br/>
            <label for="minutos">Minutos:</label><br/>
            <input type="number" id="minutos" name="minutos" placeholder="Minutos" min="1" max="200000" value="<?php echo old('minutos') != null ? old('minutos') : $productoManoObra->minutos;?>"/><br/>
            <br/><input type="submit" class="btn btn-primary" value="Actualizar Asociación"/>
        </form>
@endsection
    </div>
</div>


