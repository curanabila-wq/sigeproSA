@extends("layout")

{{-- Define el título que se mostrará en la pestaña del navegador --}}
@section("title", "Alta de Materias Primas")

{{-- Define el contenido principal que se insertará en el @yield('contenido') del layout --}}
@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
 <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Asociación de Materia Prima a Producto</h1>
        <h2><?php echo $producto->nombre; ?></h2>
        <form method="post" action="<?php echo route('productos-materiaprima.store'); ?>">
            @csrf
            <label for="materiaPrima">Materia Prima:</label><br/>
            <select id="materiaPrima" name="materiaPrima">
                <option value="0">Seleccione una mano de obra</option>
                <?php
                for ($i = 0; $i < count($materiaPrima); $i++) {
                    ?>
                    <option value="<?php echo $materiaPrima[$i]->id;?>"><?php echo $materiaPrima[$i]->nombre; ?></option>
                    <?php
                }
                ?>
            </select>
            <br/><label for="precio">Cantidad:</label><br/>
            <input type="number" id="cantidad" name="cantidad" placeholder="Cantidad" value="" min="1" max="200000"/><br/>
            <br/><input type="hidden" id="idProducto" name="idProducto" value="<?php echo $producto->id;?>"/>
            <input type="submit" value="Asociar Materia Prima"/>
        </form>
@endsection
    </div>
</div>

