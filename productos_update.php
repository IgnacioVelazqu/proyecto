<?php
session_start();
include('conexion.php');

// Validar admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header('Location: login.php');
    exit;
}

// Guardar cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $id = intval($_POST['id_producto']);
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = floatval($_POST['precio'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $stock_minimo = intval($_POST['stock_minimo'] ?? 10);

    $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, stock_minimo=? WHERE id_producto=?");
    $stmt->bind_param('ssdiii', $nombre, $descripcion, $precio, $stock, $stock_minimo, $id);

    if ($stmt->execute()) {
        header('Location: admin_dashboard.php');
        exit;
    } else {
        echo 'Error: ' . $stmt->error;
    }
}

// Mostrar producto actual
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM productos WHERE id_producto = $id");
    $row = $res->fetch_assoc();
} else {
    echo 'Falta id'; exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto</title>
</head>
<body>
  <h2>Editar Producto</h2>
  <form method="post">
    <input type="hidden" name="id_producto" value="<?php echo $row['id_producto']; ?>">
    
    <label>Nombre:</label><br>
    <input name="nombre" value="<?php echo htmlspecialchars($row['nombre']); ?>" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"><?php echo htmlspecialchars($row['descripcion']); ?></textarea><br><br>

    <label>Precio:</label><br>
    <input name="precio" type="number" step="0.01" value="<?php echo htmlspecialchars($row['precio']); ?>" required><br><br>

    <label>Stock:</label><br>
    <input name="stock" type="number" value="<?php echo htmlspecialchars($row['stock']); ?>" required><br><br>

    <label>Stock mínimo:</label><br>
    <input name="stock_minimo" type="number" value="<?php echo htmlspecialchars($row['stock_minimo']); ?>"><br><br>

    <button name="update_product" type="submit">Guardar</button>
  </form>
</body>
</html>
