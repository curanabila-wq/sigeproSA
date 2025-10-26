@extends("layout")

@section("title", "Materia Prima")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Detalle Materia Prima</h1>
        <h2><?php echo $materiaprima->nombre;?></h2>
        <p>Precio: <?php echo $materiaprima->precio_total;?><br/>
        Precio Unitario: <?php echo $materiaprima->precio_unitario;?></p>
@endsection
    </div>
</div>
