<?php
session_start();
if(!isset($_SESSION['usuario'])){
    Header('Location: index.php');
}

include_once('./conf/conf.php');

$id = isset($_GET['id']) ? $_GET['id'] : "";
$error = isset($_GET['error']) ? $_GET['error'] : "";

$seleccion = "SELECT usuario, email FROM usuario WHERE id=$id";
$ejecutar = mysqli_query($con, $seleccion);
$datos = mysqli_fetch_assoc($ejecutar);

if($error == 1){
    echo "<script>alert('El nombre de usuario ya existe, pruebe con otro');</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include_once('nav.php'); ?>

<div class="container py-4">
    <h1 class="h3 mb-4">Editar Usuario</h1>

    <form action="crud-usuarios.php" method="POST" class="card shadow-sm p-4">
        <input type="hidden" name="id" value="<?php echo $id ?>">
        <input type="hidden" name="bandera" value="2">

        <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control" 
                   value="<?php echo htmlspecialchars($datos['usuario']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="correo" class="form-label">Correo</label>
            <input type="email" name="correo" id="correo" class="form-control" 
                   value="<?php echo htmlspecialchars($datos['email']) ?>" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
