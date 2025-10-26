@extends("layout")

@section("title", "Manos de Obra")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Manos de Obra</h1>
        <form method="get" action="<?php echo route('manos-obra.create');?>">
            @csrf
            <input type="submit" value="Agregar Mano de Obra"/>
        </form>        
        <br/>
        <?php if (count($manosobra) > 0) { ?>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Mano de Obra</th>
                        <th scope="col">Precio por Hora</th>
                        <th scope="col">Visualizacion</th>
                        <th scope="col">Editar</th>
                        <th scope="col">Eliminacion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($manosobra); $i++) { ?>
                        <tr>
                            <td><?php echo $manosobra[$i]->nombre; ?></td>
                            <td><?php echo $manosobra[$i]->precio_hora; ?></td>
                            <td>
                                <a href="<?php echo route('manos-obra.show', 
                                    ['manos_obra' => $manosobra[$i]->id]); ?>" style="display: block;">Ver</a></td>
                            <td>
                                <a href="<?php echo route('manos-obra.edit', 
                                    ['manos_obra' => $manosobra[$i]->id]); ?>" style="display: block;">Editar</a></td>
                            <td>
                                <form method="post" action="<?php echo route('manos-obra.destroy', 
                                    ['manos_obra' => $manosobra[$i]->id]); ?>">                                    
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
            <p>No hay manos de obra disponibles.</p>
        <?php } ?>
@endsection
    </div>
</div>

