<?php
include_once 'conf/conf.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

    // Buscar la foto asociada al registro
    $res = $con->query("SELECT avatar FROM personal WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $foto = $row['avatar'];

        if (!empty($foto) && file_exists(__DIR__ . "/img/$foto")) {
            unlink(__DIR__ . "/img/$foto");
        }
    }

    // Eliminar el registro de la tabla
    $con->query("DELETE FROM personal WHERE id = $id");
}

// Redirigir de vuelta a personal.php
header("Location: personal.php");
exit;
?>

