@extends("layout")

{{-- Define el título que se mostrará en la pestaña del navegador --}}
@section("title", "Alta de Asociacion de Manos de Obra")

{{-- Define el contenido principal que se insertará en el @yield('contenido') del layout --}}
@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
 <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Asociación de Manos de Obra a Producto</h1>
        <h2><?php echo $producto->nombre; ?></h2>
        <form method="post" action="<?php echo route('productos-manoobra.store'); ?>">
            @csrf
            <label for="manoObra">Mano de Obra:</label><br/>
            <select id="manoObra" name="manoObra">
                <option value="0">Seleccione una mano de obra</option>
                <?php
                for ($i = 0; $i < count($manosObra); $i++) {
                    ?>
                    <option value="<?php echo $manosObra[$i]->id;?>"><?php echo $manosObra[$i]->nombre; ?></option>
                    <?php
                }
                ?>
            </select>
            <br/><label for="precio">Minutos:</label><br/>
            <input type="number" id="minutos" name="minutos" placeholder="Minutos" value="" min="1" max="200000"/><br/>
            <input type="hidden" id="idProducto" name="idProducto" value="<?php echo $producto->id;?>"/>
            <br/><input type="submit" class="btn btn-primary" value="Asociar Mano de Obra"/>
        </form>
@endsection
    </div>
</div>

