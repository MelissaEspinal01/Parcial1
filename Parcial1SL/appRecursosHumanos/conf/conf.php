<?php
// Configuración de conexión a la base de datos
$server = "127.0.0.1:3307";  // Puerto que usa tu XAMPP
$user = "root";               // Usuario de MySQL
$pwd = "";                    // Contraseña de root (vacía si no tiene)
$db = "dbrrhh";               // Nombre de tu base de datos

// Crear conexión
$con = new mysqli($server, $user, $pwd, $db);

// Verificar conexión
if ($con->connect_error) {
    die("Error de conexión: " . $con->connect_error);
}
 echo "¡Conexión exitosa!";
?>

