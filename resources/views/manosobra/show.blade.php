@extends("layout")

@section("title", "Mano de Obra")

@section("contenido")
<div style="min-height: 100vh; background-color: #6610f2; padding: 50px 0; color: white;">
        <div class="container">     {{-- esto lo cree para que el texto no se fuera a los bordes de la pagina--}}
        <h1>Detalle Mano de Obra</h1>
        <h2><?php echo $manoobra->nombre;?></h2>
        <p>Precio: <?php echo $manoobra->precio_hora;?><br/>
@endsection
    </div>
</div>
