@extends("layout")

@section("title", "Materias Primas")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Materias Primas</h1>
        <form method="get" action="<?php echo route('materias-primas.create');?>">
            @csrf
            <input type="submit" value="Agregar Materia Prima"/>
        </form>        
        <br/>
        <?php if (count($materiasPrimas) > 0) { ?>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Materia Prima</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Precio Unitario</th>
                        <th scope="col">Visualizacion</th>
                        <th scope="col">Edicion</th>
                        <th scope="col">Eliminacion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($materiasPrimas); $i++) { ?>
                        <tr>
                            <td><?php echo $materiasPrimas[$i]->nombre; ?></td>
                            <td><?php echo $materiasPrimas[$i]->precio_total; ?></td>
                            <td><?php echo $materiasPrimas[$i]->precio_unitario; ?></td>
                            <td>
                                <a href="<?php echo route('materias-primas.show', 
                                    ['materias_prima' => $materiasPrimas[$i]->id]); ?>" style="display: block;">Ver</a></td>
                            <td>
                                <a href="<?php echo route('materias-primas.edit', 
                                    ['materias_prima' => $materiasPrimas[$i]->id]); ?>" style="display: block;">Editar</a></td>
                            <td>
                                <form method="post" action="<?php echo route('materias-primas.destroy', 
                                    ['materias_prima' => $materiasPrimas[$i]->id]); ?>">                                    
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
            <p>No hay materias primas disponibles.</p>
        <?php } ?>
@endsection
    </div>
</div>