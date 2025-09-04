<?php
include_once 'conf/conf.php';

$personal = [
    'id' => '',
    'nombres' => '',
    'apellidos' => '',
    'dui' => '',
    'telefono' => '',
    'email' => '',
    'departamento' => '',
    'distrito' => '',
    'direccion' => '',
    'avatar' => ''
];

// Si se recibe un id, cargar los datos
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $con->query("SELECT * FROM personal WHERE id = $id");
    if($res->num_rows > 0){
        $personal = $res->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $personal['id'] ? 'Editar' : 'Agregar' ?> Persona</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<?php include 'nav.php'; ?>

<div class="container py-4">
    <h1 class="h3"><?= $personal['id'] ? 'Editar' : 'Agregar' ?> Persona</h1>
    <form action="guardar-personal.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $personal['id'] ?>">
        
        <div class="mb-3">
            <label>Nombres</label>
            <input type="text" name="nombres" class="form-control" value="<?= htmlspecialchars($personal['nombres']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Apellidos</label>
            <input type="text" name="apellidos" class="form-control" value="<?= htmlspecialchars($personal['apellidos']) ?>" required>
        </div>
        <div class="mb-3">
            <label>DUI</label>
            <input type="text" name="dui" class="form-control" value="<?= htmlspecialchars($personal['dui']) ?>">
        </div>
        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($personal['telefono']) ?>">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($personal['email']) ?>">
        </div>
        <div class="mb-3">
            <label>Departamento</label>
            <input type="departamento" name="departamento" class="form-control" value="<?= htmlspecialchars($personal['departamento']) ?>">
        </div>
        <div class="mb-3">
            <label>Distrito</label>
            <input type="distrito" name="distrito" class="form-control" value="<?= htmlspecialchars($personal['distrito']) ?>">
        </div>
        <div class="mb-3">
            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($personal['direccion']) ?>">
        </div>
        <div class="mb-3">
            <label>Avatar</label><br>
            <?php if(!empty($personal['avatar'])): ?>
                <img src="img/<?= htmlspecialchars($personal['avatar']) ?>" style="width:80px;height:80px;border-radius:50%;"><br>
            <?php endif; ?>
            <input type="file" name="avatar" class="form-control">
        </div>
        
        <button type="submit" class="btn btn-success"><?= $personal['id'] ? 'Actualizar' : 'Guardar' ?></button>
        <a href="personal.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
