<?php
$conexion = new mysqli("localhost", "root", "", "proyectoutudb");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$usuario = $_POST['usuario'];
$clave = password_hash($_POST['clave'], PASSWORD_DEFAULT); // 🔒 encriptar contraseña

$sql = "INSERT INTO usuarios (usuario, clave) VALUES (?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $usuario, $clave);

if ($stmt->execute()) {
    echo "Usuario registrado correctamente. <a href='login.php'>Ir al login</a>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
