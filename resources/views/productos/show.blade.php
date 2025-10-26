@extends("layout")

@section("title", "Producto")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Detalle Producto</h1>
        <h2><?php echo $producto->nombre;?></h2>
        <p>Precio: <?php echo $producto->precio;?><br/>
@endsection
    </div>
</div>

