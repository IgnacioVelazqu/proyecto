<?php
session_start();
include('conexion.php');
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
$res = $conn->query('SELECT * FROM Producto');
?>
<!DOCTYPE html><html><body>
<h2>Gestión de Productos</h2>
<a href="admin_dashboard.php">Volver</a>
<h3>Nuevo producto</h3>
<form method="post" action="productos_create.php">
  <input name="nombre" placeholder="Nombre" required><br>
  <textarea name="descripcion" placeholder="Descripción"></textarea><br>
  <input name="precio" placeholder="Precio" required type="number" step="0.01"><br>
  <input name="stock" placeholder="Stock" required type="number"><br>
  <input name="imagen" placeholder="imagen.jpg"><br>
  <button name="create_product" type="submit">Crear</button>
</form>
<h3>Listado</h3>
<table border="1"><tr><th>ID</th><th>Nombre</th><th>Acciones</th></tr>
<?php while($row = $res->fetch_assoc()): ?>
  <tr>
    <td><?php echo $row['id_producto']; ?></td>
    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
    <td>
      <a href="productos_update.php?id=<?php echo $row['id_producto']; ?>">Editar</a> |
      <a href="productos_delete.php?id=<?php echo $row['id_producto']; ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
    </td>
  </tr>
<?php endwhile; ?>
</table>
</body></html>