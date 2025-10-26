@extends("layout")

@section("title", "Productos")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Productos</h1>
        <form method="get" action="<?php echo route('productos.create');?>">
            @csrf
            <input type="submit" value="Agregar Producto"/>
        </form>        
        <br/>
        <?php if (count($productos) > 0) { ?>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Producto</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Visualizacion</th>
                        <th scope="col">Edicion</th>
                        <th scope="col">Eliminacion</th>
                        <th scope="col">Manos de obra</th>
                        <th scope="col">Materias primas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($productos); $i++) { ?>
                        <tr>
                            <td><?php echo $productos[$i]->nombre; ?></td>
                            <td><?php echo $productos[$i]->precio; ?></td>
                            <td>
                                <a href="<?php echo route('productos.show', 
                                    ['producto' => $productos[$i]->id]); ?>" style="display: block;">Ver</a></td>
                            <td>
                                <a href="<?php echo route('productos.edit', 
                                    ['producto' => $productos[$i]->id]); ?>" style="display: block;">Editar</a></td>
                            <td>
                                <form method="post" action="<?php echo route('productos.destroy', 
                                    ['producto' => $productos[$i]->id]); ?>">                                    
                                    @csrf
                                    @method("delete")
                                    <input type="submit" value="Eliminar" onclick="return confirm('Confirme que desea eliminar.')"/>
                                </form>
                            </td>
                            <td>
                                <a href="<?php echo route('productos-manoobra.show', 
                                    ['productos_manoobra' => $productos[$i]->id]); ?>" style="display: block;">Manos de Obra Asociadas</a></td>
                            <td>
                                <a href="<?php echo route('productos-materiaprima.show', 
                                    ['productos_materiaprima' => $productos[$i]->id]); ?>" style="display: block;">Materias Primas Asociadas</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p>No hay productos disponibles.</p>
        <?php } ?>
@endsection
    </div>
</div>


