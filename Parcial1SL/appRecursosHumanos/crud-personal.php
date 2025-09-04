<?php
include 'conf/conf.php';

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';
$id = $_POST['id'] ?? $_GET['id'] ?? 0;

if ($accion === 'crear' || $accion === 'editar') {
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $dui = $_POST['dui'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $departamento = $_POST['departamento'];
    $distrito = $_POST['distrito'];
    $direccion = $_POST['direccion'];
    $avatar = $_POST['avatar'];

    // Validar DUI único
    if ($accion === 'crear') {
        $sqlCheck = "SELECT id FROM personal WHERE dui='$dui'";
    } else {
        $sqlCheck = "SELECT id FROM personal WHERE dui='$dui' AND id<>$id";
    }
    $res = mysqli_query($con, $sqlCheck);
    if (mysqli_num_rows($res) > 0) {
        echo "<script>alert('El DUI ya está registrado'); window.history.back();</script>";
        exit;
    }

    // Insertar o actualizar
    if ($accion === 'crear') {
        $sql = "INSERT INTO personal 
            (nombres, apellidos, dui, telefono, email, departamento, distrito, direccion, avatar) 
            VALUES (
            '$nombres','$apellidos','$dui','$telefono','$email',
            '$departamento','$distrito','$direccion','$avatar')";
    } else {
        $sql = "UPDATE personal SET 
            nombres='$nombres',
            apellidos='$apellidos',
            dui='$dui',
            telefono='$telefono',
            email='$email',
            departamento='$departamento',
            distrito='$distrito',
            direccion='$direccion',
            avatar='$avatar'
            WHERE id=$id";
    }

    mysqli_query($con, $sql);
    header("Location: personal.php");
    exit;
}

if ($accion === 'eliminar' && $id > 0) {
    $sql = "DELETE FROM personal WHERE id=$id";
    mysqli_query($con, $sql);
    header("Location: personal.php");
    exit;
}

// Si no hay acción válida, regresar a listado
header("Location: personal.php");
exit;

