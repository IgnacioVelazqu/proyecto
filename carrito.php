<?php
session_start();
include('conexion.php');
// Mostrar y procesar carrito simple
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
// Procesar checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    // Para demo, creamos un pedido con cliente 1 si existe
    $cliente_id = 1;
    $stmt = $conn->prepare("INSERT INTO Pedido (fecha, estado, id_cliente) VALUES (CURDATE(), ?, ?)");
    $estado = 'Pendiente';
    $stmt->bind_param('si', $estado, $cliente_id);
    $stmt->execute();
    $pedido_id = $conn->insert_id;
    foreach($_SESSION['cart'] as $prod_id => $qty) {
        $stmt2 = $conn->prepare("INSERT INTO DetallePedido (cantidad, id_pedido, id_producto) VALUES (?, ?, ?)");
        $stmt2->bind_param('iii', $qty, $pedido_id, $prod_id);
        $stmt2->execute();
        // actualizar stock
        $stmt3 = $conn->prepare("UPDATE Producto SET stock = stock - ? WHERE id_producto = ?");
        $stmt3->bind_param('ii', $qty, $prod_id);
        $stmt3->execute();
    }
    $_SESSION['cart'] = [];
    echo '<p>Pedido creado correctamente. ID: '.htmlspecialchars($pedido_id).'</p>';
}
// Mostrar items
$items = [];
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $in = implode(',', array_map('intval',$ids));
    $sql = "SELECT * FROM Producto WHERE id_producto IN ($in)";
    $res = $conn->query($sql);
    while($r = $res->fetch_assoc()) { $items[$r['id_producto']] = $r; }
}
?>
<!DOCTYPE html><html><body>
<h2>Carrito</h2>
<a href="index.php">Seguir comprando</a>
<?php if (empty($_SESSION['cart'])): ?>
    <p>El carrito está vacío.</p>
<?php else: ?>
    <form method="post">
    <ul>
    <?php foreach($_SESSION['cart'] as $pid => $qty): ?>
        <li><?php echo htmlspecialchars($items[$pid]['nombre']); ?> x <?php echo $qty; ?></li>
    <?php endforeach; ?>
    </ul>
    <button name="checkout" type="submit">Finalizar compra</button>
    </form>
<?php endif; ?>
</body></html>