@extends("layout")

@section("title", "Materia Primas Asociadas al producto")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Materias Primas Asociadas</h1>
        <h2><?php echo $producto->nombre;?></h2>
        
        <form method="get" action="<?php echo route('productos-materiaprima.createWithProduct', 
                ["productos_materiaprima" => $producto->id]);?>">
            @csrf
            <input type="submit" value="Asociar Materia Prima"/>
        </form>        
        <br/>
        <?php if (count($materiaPrima) > 0) { ?>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Materia Prima Asociada</th>
                        <th scope="col">Minutos</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Edicion</th>
                        <th scope="col">Eliminacion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($materiaPrima); $i++) { ?>
                        <tr>
                            <td><?php echo $materiaPrima[$i]->nombre; ?></td>
                            <td><?php echo $materiaPrima[$i]->cantidad; ?></td>
                            <td><?php echo $materiaPrima[$i]->precio; ?></td>
                            <td>
                                <a href="<?php echo route('productos-materiaprima.edit', 
                                    ['productos_materiaprima' => $materiaPrima[$i]->id]); ?>" style="display: block;">Editar</a>
                            </td>
                            <td>
                                <form method="post" action="<?php echo route('productos-materiaprima.destroy', 
                                    ['productos_materiaprima' => $materiaPrima[$i]->id]); ?>">                                    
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
            <p>No hay materias primas asociadas al producto.</p>
        <?php } ?>
@endsection
    </div>
</div>

