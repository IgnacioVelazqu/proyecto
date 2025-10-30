document.addEventListener('DOMContentLoaded', () => {
  // Botón INICIO
  const navInicio = document.getElementById('nav-inicio');
  if (navInicio) {
    navInicio.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
      document.querySelectorAll('.hero-nav a').forEach(l => l.classList.remove('activo'));
      navInicio.classList.add('activo');
    });
  }
  
document.querySelectorAll('.hero-nav a').forEach(link => {
  link.addEventListener('click', function(e) {
    // Solo si tiene data-seccion o es el INICIO
    const seccion = this.getAttribute('data-seccion') || (this.id === 'nav-inicio' ? 'hero-inicio' : null);
    if (seccion) {
      e.preventDefault();
      mostrarSeccion(seccion);
    }
  });
});
  // Navegación por secciones
  const links = document.querySelectorAll('.hero-nav a[data-seccion]');
  links.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      links.forEach(l => l.classList.remove('activo'));
      this.classList.add('activo');
      mostrarSeccion(this.getAttribute('data-seccion'));
    });
  });

  if (!window.location.hash) {
    mostrarSeccion('Inicio');
    document.querySelector('.hero-nav a[data-seccion="inicio"]').classList.add('activo');
  } else {
    const hash = window.location.hash.replace('#', '');
    mostrarSeccion(hash);
    const link = document.querySelector(`.hero-nav a[data-seccion="${hash}"]`);
    if (link) link.classList.add('activo');
  }

  // Inicializar productos y carrito
  renderizarProductos();
  cargarCarrito();
  actualizarCarrito();

  // Formularios
  const pedidoForm = document.getElementById("pedido-form");
  if (pedidoForm) {
    pedidoForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Pedido personalizado agregado al carrito (simulado)");
      pedidoForm.reset();
    });
  }
  const contactoForm = document.getElementById("form-contacto");
  if (contactoForm) {
    contactoForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Mensaje enviado (simulado)");
      contactoForm.reset();
    });
  }
  const loginForm = document.getElementById("login-form");
  if (loginForm) {
    loginForm.addEventListener("submit", loginUsuario);
    const regBtn = document.getElementById("register");
    if (regBtn) regBtn.addEventListener("click", registrarUsuario);
  }

  // Carrito botones
  const btnEliminar = document.getElementById("eliminar-seleccionados");
  if (btnEliminar) btnEliminar.addEventListener("click", eliminarSeleccionados);
  const btnFinalizar = document.getElementById("finalizar-pedido");
  if (btnFinalizar) btnFinalizar.addEventListener("click", finalizarPedido);
});

// ==== Mostrar/Ocultar Secciones ====
function mostrarSeccion(id) {
  document.querySelectorAll('.seccion').forEach(sec => sec.classList.remove('activa'));
  const seccion = document.getElementById(id);
  if (seccion) seccion.classList.add('activa');
  window.location.hash = id;
  if (id === "productos") renderizarProductos();
}

// ==== Productos y Tienda ====
const productos = [
  {
    id: 1,
    nombre: "Don Jacinto Tannat",
    precio: 450,
    imagen: "Imagenes/VinoRoble2.png",
    imagenHover: "Imagenes/VinoRoble.png",
    descripcion: "Vino tinto intenso, ideal para carnes rojas."
  },
  {
    id: 2,
    nombre: "Don Jacinto Torrontés",
    precio: 400,
    imagen: "Imagenes/VinoBlanco.png",
    imagenHover: "Imagenes/BlancoDulce.png",
    descripcion: "Blanco fresco, perfecto para pescados y mariscos."
  },
  {
    id: 3,
    nombre: "Don Jacinto Rosado",
    precio: 420,
    imagen: "Imagenes/VinoRosado.png",
    imagenHover: "Imagenes/RosadoFrutado.png",
    descripcion: "Rosado frutado, ideal para aperitivos y postres."
  }
];

function renderizarProductos() {
  const contenedor = document.getElementById("productos-lista");
  if (!contenedor) return;
  contenedor.innerHTML = "";
  productos.forEach((prod) => {
    const div = document.createElement("div");
    div.className = "producto";
    div.innerHTML = `
      <div class="img-hover">
        <img src="${prod.imagen}" class="img-normal" alt="${prod.nombre}">
        <img src="${prod.imagenHover}" class="img-hovered" alt="${prod.nombre} Botella">
      </div>
      <h3>${prod.nombre}</h3>
      <p>${prod.descripcion}</p>
      <p>Precio: $${prod.precio}</p>
      <button class="btn" data-id="${prod.id}" type="button">Agregar al carrito</button>
    `;
    contenedor.appendChild(div);
  });
  // Botones agregar al carrito
  contenedor.querySelectorAll('button[data-id]').forEach(btn => {
    btn.addEventListener('click', () => agregarAlCarrito(Number(btn.dataset.id)));
  });
}

// ==== Carrito ====
let carrito = [];

function agregarAlCarrito(id) {
  const producto = productos.find((p) => p.id === id);
  if (producto) {
    carrito.push(producto);
    guardarCarrito();
    actualizarCarrito();
  }
}

function actualizarCarrito() {
  const carritoItems = document.getElementById("carrito-items");
  const total = document.getElementById("carrito-total");
  const miniTotal = document.getElementById("carrito-mini-total");
  if (!carritoItems || !total || !miniTotal) return;

  carritoItems.innerHTML = "";
  let totalPrecio = 0;

  carrito.forEach((producto, index) => {
    const li = document.createElement("li");
    li.innerHTML = `
      <input type="checkbox" class="item-checkbox" data-index="${index}">
      ${producto.nombre} - $${producto.precio}
    `;
    carritoItems.appendChild(li);
    totalPrecio += producto.precio;
  });

  total.textContent = totalPrecio;
  miniTotal.textContent = totalPrecio;
}

function eliminarSeleccionados() {
  const checkboxes = document.querySelectorAll('.item-checkbox');
  const indicesAEliminar = [];
  checkboxes.forEach((cb) => {
    if (cb.checked) {
      indicesAEliminar.push(Number(cb.dataset.index));
    }
  });
  indicesAEliminar.sort((a, b) => b - a).forEach(i => carrito.splice(i, 1));
  guardarCarrito();
  actualizarCarrito();
}

function finalizarPedido() {
  if (carrito.length === 0) {
    alert("El carrito está vacío.");
  } else {
    alert("¡Pedido realizado con éxito! Gracias por su compra.");
    carrito.length = 0;
    guardarCarrito();
    actualizarCarrito();
  }
}

function guardarCarrito() {
  localStorage.setItem('carrito', JSON.stringify(carrito));
}
function cargarCarrito() {
  const guardado = localStorage.getItem('carrito');
  carrito = guardado ? JSON.parse(guardado) : [];
}

// ==== Login y Registro (simulado) ====
function loginUsuario(e) {
  e.preventDefault();
  const user = document.getElementById("username").value;
  const pass = document.getElementById("password").value;
  const msg = document.getElementById("login-msg");
  const savedUser = localStorage.getItem("usuario");
  const savedPass = localStorage.getItem("contrasena");

  if (user === savedUser && pass === savedPass) {
    msg.textContent = `Bienvenido, ${user}!`;
    msg.style.color = "green";
  } else {
    msg.textContent = "Usuario o contraseña incorrectos";
    msg.style.color = "red";
  }
}

function registrarUsuario() {
  const user = document.getElementById("username").value;
  const pass = document.getElementById("password").value;
  if (user && pass) {
    localStorage.setItem("usuario", user);
    localStorage.setItem("contrasena", pass);
    alert("Usuario registrado correctamente");
  } else {
    alert("Completa todos los campos para registrarte");
  }
}

