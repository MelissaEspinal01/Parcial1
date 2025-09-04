<?php
include_once '../conf/conf.php';

$id = $_GET['id'] ?? 0;
$modo = $id > 0 ? 'editar' : 'agregar';
$errores = [];
$datos = [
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


if ($modo == 'editar') {
    $stmt = $con->prepare("SELECT * FROM personal WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows) {
        $datos = $res->fetch_assoc();
    } else {
        header('Location: personal.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $datos = [
        'nombres' => $_POST['nombres'],
        'apellidos' => $_POST['apellidos'],
        'dui' => $_POST['dui'],
        'telefono' => $_POST['telefono'],
        'email' => $_POST['email'],
        'departamento' => $_POST['departamento'],
        'distrito' => $_POST['distrito'],
        'direccion' => $_POST['direccion'],
        'avatar' => $_POST['avatar'] 
    ];

    // Validaciones
    if ($datos['nombres'] == '') $errores[] = "Ingrese nombres";
    if ($datos['apellidos'] == '') $errores[] = "Ingrese apellidos";
    if ($datos['dui'] == '') $errores[] = "Ingrese DUI";

    // Validar DUI único
    $sql = $modo == 'agregar' 
        ? "SELECT id FROM personal WHERE dui=?" 
        : "SELECT id FROM personal WHERE dui=? AND id<>?";
    $stmt = $con->prepare($sql);
    if ($modo == 'agregar') {
        $stmt->bind_param("s", $datos['dui']);
    } else {
        $stmt->bind_param("si", $datos['dui'], $id);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows) {
        $errores[] = "El DUI ya está registrado";
    }

    // Insertar o actualizar
    if (empty($errores)) {
        if ($modo == 'agregar') {
            $stmt = $con->prepare("INSERT INTO personal 
                (nombres, apellidos, dui, telefono, email, departamento, distrito, direccion, avatar) 
                VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssssss",
                $datos['nombres'], $datos['apellidos'], $datos['dui'],
                $datos['telefono'], $datos['email'], $datos['departamento'],
                $datos['distrito'], $datos['direccion'], $datos['avatar']
            );
            $stmt->execute();
        } else {
            $stmt = $con->prepare("UPDATE personal SET 
                nombres=?, apellidos=?, dui=?, telefono=?, email=?, 
                departamento=?, distrito=?, direccion=?, avatar=? 
                WHERE id=?");
            $stmt->bind_param("sssssssssi",
                $datos['nombres'], $datos['apellidos'], $datos['dui'],
                $datos['telefono'], $datos['email'], $datos['departamento'],
                $datos['distrito'], $datos['direccion'], $datos['avatar'], $id
            );
            $stmt->execute();
        }
        header('Location: personal.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst($modo) ?> Persona</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="mb-4"><?= ucfirst($modo) ?> Persona</h1>

    <?php if(!empty($errores)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach($errores as $e) echo "<li>$e</li>"; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Nombres</label>
            <input type="text" name="nombres" class="form-control" value="<?= htmlspecialchars($datos['nombres']) ?>">
        </div>
        <div class="mb-3">
            <label>Apellidos</label>
            <input type="text" name="apellidos" class="form-control" value="<?= htmlspecialchars($datos['apellidos']) ?>">
        </div>
        <div class="mb-3">
            <label>DUI</label>
            <input type="text" name="dui" class="form-control" value="<?= htmlspecialchars($datos['dui']) ?>">
        </div>
        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($datos['telefono']) ?>">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($datos['email']) ?>">
        </div>
        <div class="mb-3">
            <label>Departamento</label>
            <input type="text" name="departamento" class="form-control" value="<?= htmlspecialchars($datos['departamento']) ?>">
        </div>
        <div class="mb-3">
            <label>Distrito</label>
            <input type="text" name="distrito" class="form-control" value="<?= htmlspecialchars($datos['distrito']) ?>">
        </div>
        <div class="mb-3">
            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($datos['direccion']) ?>">
        </div>
        <div class="mb-3">
            <label>Avatar (ruta/nombre)</label>
            <input type="text" name="avatar" class="form-control" value="<?= htmlspecialchars($datos['avatar']) ?>">
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="personal.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>

