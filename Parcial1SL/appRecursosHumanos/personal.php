<?php
include_once 'conf/conf.php';

// Obtener todos los registros de personal
$result = $con->query("SELECT * FROM personal ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Personal</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<?php include 'nav.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 m-0">Personal</h1>
        <a class="btn btn-primary" href="form-personal.php">Agregar Persona</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle m-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Avatar</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>DUI</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Departamento</th>
                            <th>Distrito</th>
                            <th>Dirección</th>
                            <th>Fecha registro</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows == 0): ?>
                            <tr><td colspan="9" class="text-center py-4">No hay registros</td></tr>
                        <?php else: ?>
                            <?php while($p = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if(!empty($p['avatar'])): ?>
                                            <img src="img/<?= htmlspecialchars($p['avatar']) ?>" style="width:50px;height:50px;border-radius:50%;">
                                        <?php else: ?>
                                            <img src="img/avatar.png" style="width:50px;height:50px;border-radius:50%;">
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($p['nombres']) ?></td>
                                    <td><?= htmlspecialchars($p['apellidos']) ?></td>
                                    <td><?= htmlspecialchars($p['dui']) ?></td>
                                    <td><?= htmlspecialchars($p['telefono']) ?></td>
                                    <td><?= htmlspecialchars($p['email']) ?></td>
                                    <td><?= htmlspecialchars($p['departamento']) ?></td>
                                    <td><?= htmlspecialchars($p['distrito']) ?></td>
                                    <td><?= htmlspecialchars($p['direccion']) ?></td>
                                    <td><?= $p['fecha_registro'] ?></td>
                                    <td class="text-center">
                                        <a class="btn btn-sm btn-outline-secondary" href="form-personal.php?id=<?= $p['id'] ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="eliminar-personal.php?id=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar este registro?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

