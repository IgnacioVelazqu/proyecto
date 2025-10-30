<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bodegas Sauce S.A.</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header>
    <div class="container header-container">
      <h1 class="logo">Bodegas Sauce S.A.</h1>
      <nav>
        <ul class="nav-list">
          <li><a href="#" onclick="mostrarSeccion('inicio')">Inicio</a></li>
          <li><a href="#" onclick="mostrarSeccion('productos')">Productos</a></li>
          <li><a href="#" onclick="mostrarSeccion('personalizar')">Pedido</a></li>
          <li><a href="#" onclick="mostrarSeccion('contacto')">Contacto</a></li>
          <li><a href="#" onclick="mostrarSeccion('login')">Login</a></li>
          <li><a href="#" onclick="mostrarSeccion('carrito')">🛒 <span id="cart-count">0</span></a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">
    <section id="inicio" class="seccion activa">
      <h2>Bienvenidos</h2>
      <p>Descubrí los mejores vinos de Sauce, directo del productor a tu casa.</p>
    </section>

    <section id="productos" class="seccion">
      <h2>Catálogo de Vinos</h2>
      <div class="productos-container" id="productos-lista"></div>
    </section>

    <section id="personalizar" class="seccion">
      <h2>Personalizar Pedido</h2>
      <form id="pedido-form" class="formulario">
        <input type="text" placeholder="Nombre del vino" required />
        <input type="number" placeholder="Cantidad" min="1" required />
        <textarea placeholder="Comentarios adicionales"></textarea>
        <button type="submit" class="btn">Agregar al carrito</button>
      </form>
    </section>

    <section id="contacto" class="seccion">
      <h2>Contacto</h2>
      <form id="form-contacto" class="formulario">
        <input type="text" placeholder="Nombre" required />
        <input type="email" placeholder="Correo" required />
        <textarea placeholder="Mensaje" required></textarea>
        <button type="submit" class="btn">Enviar</button>
      </form>
    </section>

    <section id="login" class="seccion">
      <h2>Iniciar Sesión / Registrarse</h2>
      <form id="login-form" class="formulario">
        <input type="text" id="username" placeholder="Usuario" required />
        <input type="password" id="password" placeholder="Contraseña" required />
        <div class="btn-group">
          <button type="submit" class="btn">Iniciar sesión</button>
          <button type="button" id="register" class="btn btn-outline">Registrarse</button>
        </div>
      </form>
      <p id="login-msg" class="mensaje"></p>
    </section>

    <section id="carrito" class="seccion">
  <h2>Tu Carrito</h2>
  <ul id="carrito-items" class="carrito-lista"></ul>
  <p class="total">Total: $<span id="carrito-total">0</span></p>
  
  <div class="btn-group">
    <button class="btn btn-outline" onclick="eliminarSeleccionados()">Eliminar seleccionados</button>
    <button class="btn" onclick="finalizarPedido()">Finalizar pedido</button>
  </div>
</section>

  </main>

  <footer>
    <div class="container">
      <p>&copy; 2025 Bodegas Sauce S.A. - Todos los derechos reservados</p>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>
<?php
include("conexion.php");

$sql = "SELECT * FROM Producto";
$result = $conn->query($sql);
?>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
