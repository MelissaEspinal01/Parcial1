<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include_once('nav.php'); ?>

<div class="container py-4">
    <h1 class="h3 mb-4">Agregar Usuario</h1>

    <form action="crud-usuarios.php" method="POST" class="card shadow-sm p-4">
        <input type="hidden" name="bandera" value="1">

        <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control" 
                   placeholder="Ingrese su nombre de usuario" 
                   value="<?php echo isset($_GET['usuario']) ? htmlspecialchars($_GET['usuario']) : '' ?>" 
                   required>
        </div>

        <div class="mb-3">
            <label for="correo" class="form-label">Correo</label>
            <input type="email" name="correo" id="correo" class="form-control" 
                   placeholder="Ingrese su correo válido" 
                   value="<?php echo isset($_GET['correo']) ? htmlspecialchars($_GET['correo']) : '' ?>" 
                   required>
        </div>

        <div class="mb-3">
            <label for="pwd" class="form-label">Contraseña</label>
            <input type="password" name="pwd" id="pwd" class="form-control" placeholder="*********" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
