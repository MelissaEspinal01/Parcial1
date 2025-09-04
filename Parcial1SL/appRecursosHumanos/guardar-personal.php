<?php
include_once 'conf/conf.php';

$id = $_POST['id'] ?? '';
$nombres = $_POST['nombres'];
$apellidos = $_POST['apellidos'];
$dui = $_POST['dui'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];
$departamento = $_POST['departamento'];
$distrito = $_POST['distrito'];
$direccion = $_POST['direccion'];

// Manejo de imagen
$avatar = '';
if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0){
    $avatar = time().'_'.$_FILES['avatar']['name'];
    move_uploaded_file($_FILES['avatar']['tmp_name'], 'img/'.$avatar);
}

// --- Validación de DUI único ---
if($id){
    // Edición: validar que no exista otro con ese DUI
    $sqlCheck = "SELECT id FROM personal WHERE dui='$dui' AND id<>$id";
} else {
    // Nuevo registro
    $sqlCheck = "SELECT id FROM personal WHERE dui='$dui'";
}
$check = mysqli_query($con, $sqlCheck);

if(mysqli_num_rows($check) > 0){
    echo "<script>alert('El DUI ya está registrado.'); window.history.back();</script>";
    exit;
}

// --- Guardar o actualizar ---
if($id){
    $sql = "UPDATE personal SET
        nombres='$nombres',
        apellidos='$apellidos',
        dui='$dui',
        telefono='$telefono',
        email='$email',
        departamento='$departamento',
        distrito='$distrito',
        direccion='$direccion'";
    
    if($avatar){
        $sql .= ", avatar='$avatar'";
    }

    $sql .= " WHERE id=$id";
} else {
    $sql = "INSERT INTO personal 
        (nombres, apellidos, dui, telefono, email, departamento, distrito, direccion, avatar) 
        VALUES 
        ('$nombres','$apellidos','$dui','$telefono','$email','$departamento','$distrito','$direccion','$avatar')";
}

mysqli_query($con, $sql);
header('Location: personal.php');
exit;
