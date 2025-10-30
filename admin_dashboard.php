<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html><body>
<h2>Admin - Dashboard</h2>
<p>Bienvenido, <?php echo htmlspecialchars($_SESSION['admin']); ?></p>
<ul>
  <li><a href="admin_productos.php">Gestión de productos</a></li>
  <li><a href="logout.php">Cerrar sesión</a></li>
</ul>
</body></html>