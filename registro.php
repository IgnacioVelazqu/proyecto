<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre    = $_POST['nombre'];
    $apellido  = $_POST['apellido'];
    $correo    = $_POST['correo'];
    $telefono  = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $usuario   = $_POST['usuario'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encriptar

    $sql = "INSERT INTO Cliente (nombre, apellido, correo, telefono, direccion, usuario, password)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $nombre, $apellido, $correo, $telefono, $direccion, $usuario, $password);

    if ($stmt->execute()) {
        echo "Registro exitoso ✅";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
