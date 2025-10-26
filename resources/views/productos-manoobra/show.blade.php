@extends("layout")

@section("title", "Materia Prima")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Manos de Obra Asociadas al Producto</h1>
        <h2><?php echo $producto->nombre;?></h2>
        
        <form method="get" action="<?php echo route('productos-manoobra.createWithProduct', 
                ["productos_manoobra" => $producto->id]);?>">
            @csrf
            <input type="submit" value="Asociar Mano de Obra"/>
        </form>        
        <br/>
        <?php if (count($manosObra) > 0) { ?>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Mano de Obra</th>
                        <th scope="col">Minutos</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Edicion</th>
                        <th scope="col">Eliminacion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($manosObra); $i++) { ?>
                        <tr>
                            <td><?php echo $manosObra[$i]->nombre; ?></td>
                            <td><?php echo $manosObra[$i]->minutos; ?></td>
                            <td><?php echo $manosObra[$i]->precio; ?></td>
                            <td>
                                <a href="<?php echo route('productos-manoobra.edit', 
                                    ['productos_manoobra' => $manosObra[$i]->id]); ?>" style="display: block;">Editar</a>
                            </td>
                            <td>
                                <form method="post" action="<?php echo route('productos-manoobra.destroy', 
                                    ['productos_manoobra' => $manosObra[$i]->id]); ?>">                                    
                                    @csrf
                                    @method("delete")
                                    <input type="submit" value="Eliminar" onclick="return confirm('Confirme que desea eliminar.')"/>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p>No hay manos de obra asociadas al producto.</p>
        <?php } ?>
@endsection
    </div>
</div>

