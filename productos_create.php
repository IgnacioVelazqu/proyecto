<?php
session_start();
include('conexion.php');

// Validar que sea admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_product'])) {
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = floatval($_POST['precio'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $stock_minimo = intval($_POST['stock_minimo'] ?? 10);
    $imagen = $_POST['imagen'] ?? 'default.jpg';

    $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, stock_minimo, imagen) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssdiis', $nombre, $descripcion, $precio, $stock, $stock_minimo, $imagen);

    if ($stmt->execute()) {
        header('Location: admin_dashboard.php');
        exit;
    } else {
        echo 'Error: ' . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Producto</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h2>Agregar Producto</h2>
  <form method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"></textarea><br><br>

    <label>Precio:</label><br>
    <input type="number" step="0.01" name="precio" required><br><br>

    <label>Stock inicial:</label><br>
    <input type="number" name="stock" required><br><br>

    <label>Stock mínimo:</label><br>
    <input type="number" name="stock_minimo" value="10"><br><br>

    <label>Imagen (opcional):</label><br>
    <input type="text" name="imagen" placeholder="default.jpg"><br><br>

    <button type="submit" name="create_product">Guardar</button>
  </form>
</body>
</html>
