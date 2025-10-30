<?php
session_start();
include('conexion.php');

// Validar admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restock_product'])) {
    $id = intval($_POST['id_producto']);
    $cantidad = intval($_POST['cantidad']);
    $responsable = $_SESSION['id_usuario'];

    // Actualizar stock
    $conn->query("UPDATE productos SET stock = stock + $cantidad, fecha_restock = CURDATE() WHERE id_producto = $id");

    // Registrar movimiento
    $stmt = $conn->prepare("INSERT INTO restock (id_producto, cantidad_agregada, responsable) VALUES (?, ?, ?)");
    $stmt->bind_param('iis', $id, $cantidad, $responsable);
    $stmt->execute();

    header('Location: admin_dashboard.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT nombre, stock FROM productos WHERE id_producto = $id");
    $row = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Restock Producto</title>
</head>
<body>
  <h2>Restock de: <?= htmlspecialchars($row['nombre']) ?></h2>
  <p>Stock actual: <?= $row['stock'] ?></p>

  <form method="POST">
    <input type="hidden" name="id_producto" value="<?= $id ?>">
    <label>Cantidad a agregar:</label><br>
    <input type="number" name="cantidad" required min="1"><br><br>
    <button type="submit" name="restock_product">Actualizar Stock</button>
  </form>
</body>
</html>
