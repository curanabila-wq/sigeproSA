<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú de Recursos</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .menu-container {
            max-width: 600px;
            margin: 100px auto;
            text-align: center;
        }
        .menu-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 2rem;
            color: #343a40;
        }
        .menu-btn {
            width: 100%;
            margin-bottom: 1rem;
            padding: 0.75rem;
            font-size: 1.1rem;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="menu-container">
        <div class="menu-title">Menú de Recursos</div>
        <!-- Enlaces usando nombres de ruta -->
        <a href="{{ route('productos.index') }}" class="btn btn-primary menu-btn">Productos</a>
        <a href="{{ route('materias-primas.index') }}" class="btn btn-success menu-btn">Materias Primas</a>
        <a href="{{ route('manos-obra.index') }}" class="btn btn-warning menu-btn text-dark">Manos de Obra</a>
    </div>
    <!-- Bootstrap JS (para que funcionen componentes como collapses o modals si después querés usar) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

