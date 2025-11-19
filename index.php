<?php
session_start();
$logueado = isset($_SESSION['id_usuario']);
$nombre = $_SESSION['nombre'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Naxo’s Barber</title>
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="stylesheet" href="css/dashboard_cliente.css">
  <link rel="stylesheet" href="css/model_citas.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;600&display=swap" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <style>
    .bienvenida {
      color: #FFD700;
      font-weight: 600;
      margin-left: 18px;
      letter-spacing: 1px;
      font-size: 1rem;
      display: inline-block;
      vertical-align: middle;
    }
    .btn-dashboard {
      background: #FFD700;
      color: #181818;
      border: none;
      border-radius: 8px;
      padding: 15px 24px;
      font-size: 1.1rem;
      font-weight: bold;
      cursor: pointer;
      transition: background .2s;
      box-shadow: 0 2px 6px #0005;
      margin: 10px 10px 0 0;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-dashboard:hover {
      background: #fff176;
    }
    .btn-logout {
      color: #FFD700;
      margin-left: 15px;
      font-weight: bold;
      text-decoration: none;
    }
    .btn-logout:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

 <!-- Header -->
<header class="header">
  <div class="container header-content">
    <img src="img/LOGOPRO.png" alt="Naxo’s Logo" class="logo" />
    <h1 class="brand-name">NAXO’S BARBER</h1>
    <nav class="nav">
      <a class="b" href="#inicio">Inicio</a>
      <a class="b" href="#servicios">Servicios</a>
      <a class="b" href="#galeria">Galería</a>
      <a class="b" href="pags/productos.html">Productos</a>
      <a class="b" href="pags/blog.html">Blog</a>
      <?php if (!$logueado): ?>
        <a href="login.html" class="btn-login">Login</a>
      <?php else: ?>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<!-- Hero -->
<section id="inicio" class="hero">
  <div class="hero-content" data-aos="fade-up">
    <?php if ($logueado): ?>
      <h2 class="bienvenida">
        ¡Bienvenido(a), <?php echo htmlspecialchars($nombre); ?>!
      </h2>
    <?php endif; ?>
    <h2 class="frase-hero">Estilo, precisión y actitud</h2>
    <p class="descripcion-hero">Bienvenido a Naxo’s Barber — Donde el corte es arte</p>
    <?php if ($logueado): ?>
      <div>
        <button onclick="abrirModalCita()" class="btn-dashboard">
  <i class="fas fa-calendar-plus"></i> Agendar cita
</button>
        <button onclick="window.location.href='mis_citas.php'" class="btn-dashboard">
          <i class="fas fa-calendar-alt"></i> Ver mis citas
        </button>
      </div>
    <?php else: ?>
      <a href="login.html" class="btn-primary">Agenda tu Cita</a>
    <?php endif; ?>
  </div>
</section>

  <!-- Servicios -->
  <section id="servicios" class="section servicios">
    <div class="container">
      <h2 class="section-title" data-aos="fade-right">Servicios</h2>
      <div class="cards">
          <div class="card" data-aos="zoom-in" data-aos-delay="100">
            <img src="img/corte clasico.jpg" alt="Diseño de barba">
            <h3>Corte Clasico</h3>
          </div>
        <div class="card" data-aos="zoom-in">
          <img src="img/afeitadopro.jpg" alt="Corte Clásico">
          <h3>Afeitado Profesional</h3>
        </div>
        <div class="card" data-aos="zoom-in" data-aos-delay="200">
          <img src="img/Masaje-facial.jpg" alt="Masaje facial">
          <h3>Masaje Facial</h3>
        </div>
      </div>
    </div>
  </section>

  <!-- Galería -->
  <section id="galeria" class="section galeria">
    <div class="container">
      <h2 class="section-title" data-aos="fade-left">Nuestro Trabajo</h2>
      <div class="gallery-grid" data-aos="fade-up">
        <img src="img/corte2.jpg" alt="corte 1">
        <img src="img/corte3.jpg" alt="corte 2">
        <img src="img/corte4.jpg" alt="corte 3">
        <img src="img/corte1.jpg" alt="corte 4">
      </div>
    </div>
  </section>

  <!-- CTA flotante -->
  <a href="https://wa.me/7442222516" class="boton-flotante" title="Contáctanos por WhatsApp" target="_blank">
    <i class="fab fa-whatsapp" style="font-size: 32px;"></i>
  </a>
  <!-- Botón flotante -->
  <button class="btn-flotante-carrito" onclick="abrirCarritoModal()">
    🛒 <span id="contador-carrito">0</span>
  </button>

  <!-- Modal del carrito -->
  <div id="carrito-modal" class="modal-carrito">
    <div class="modal-contenido">
      <span class="cerrar" onclick="cerrarCarritoModal()">&times;</span>
      <h2>Tu carrito</h2>
      <div id="carrito-lista"></div>
      <div id="carrito-total" class="total-carrito"></div>
      <div class="modal-botones">
        <button onclick="vaciarCarrito()" class="btn-vaciar">Vaciar carrito 🗑️</button>
        <button onclick="irAPagar()" class="btn-pagar">Ir a pagar 💳</button>
      </div>
      <button onclick="cerrarCarritoModal()" class="btn-cerrar-modal">Seguir Comprando</button>
    </div>
  </div>

  <section class="ubicacion" id="ubicacion">
    <h2>¿Dónde estamos?</h2>
      <div class="mapa-contenedor">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3818.3268712978966!2d-99.8142427!3d16.8597174!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ca59002662efb5%3A0xea3ac023136609db!2sNAXO&#39;S%20BARBER!5e0!3m2!1ses-419!2smx!4v1751636160684!5m2!1ses-419!2smx" 
      width="100%" height="400" style="border:0;" allowfullscreen="" 
      loading="lazy" referrerpolicy="no-referrer-when-downgrade">
      </iframe>
      </div>
  </section>

  <div id="modalCita" class="modal-cita" style="display:none;">
  <div class="modal-cita-contenido" id="wizardCita">
    <span class="cerrar-modal" onclick="cerrarModalCita()">&times;</span>
    <form id="formCita" autocomplete="off" onsubmit="return false;">
      <!-- PASO 1: Servicio -->
      <div id="paso1" class="wizard-paso">
        <h2>1. Elige un servicio</h2>
        <div id="serviciosGrid" class="servicios-grid"></div>
        <button type="button" class="btn-dashboard" id="btnPaso1" disabled>Continuar</button>
      </div>
      <!-- PASO 2: Barbero -->
      <div id="paso2" class="wizard-paso" style="display:none;">
        <h2>2. Elige un barbero</h2>
        <div id="barberosGrid" class="barberos-grid"></div>
        <button type="button" id="btnPaso2" class="btn-dashboard" disabled>Continuar</button>
        <button type="button" id="btnVolver1" class="btn-cancelar">Volver</button>
      </div>
      <!-- PASO 3: Horario -->
      <div id="paso3" class="wizard-paso" style="display:none;">
        <h2>3. Elige un horario</h2>
        <div id="horariosGrid" class="horarios-grid"></div>
        <button type="button" id="btnPaso3" class="btn-dashboard" disabled>Agendar cita</button>
        <button type="button" id="btnVolver2" class="btn-cancelar">Volver</button>
      </div>
      <div id="mensajeCita" class="mensaje-cita"></div>
    </form>
  </div>
</div>
<!-- =========== FIN DEL MODAL AGENDAR CITA =========== -->

<!-- Botón flotante para abrir el modal -->
<button onclick="abrirModalCita()" class="btn-abrir-cita">Agendar cita</button>


  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p>&copy; 2025 Naxo’s Barber. Todos los derechos reservados.</p>
    </div>
  </footer>

  <script>
    AOS.init();
  </script>
  <script>
    window.onload = function () {
      if (window.location.hash) {
        history.replaceState(null, null, ' ');
      }
      setTimeout(() => window.scrollTo(0, 0), 0);
    };
  </script>

  <script>
    window.addEventListener("scroll", () => {
      const header = document.querySelector(".header");
        if (window.scrollY > 20) {
          header.classList.add("scroll-activo");
        }else {
          header.classList.remove("scroll-activo");
        }
    });
  </script> 
<script>

function abrirModalCita() {
  document.getElementById('modalCita').style.display = 'flex';
  cargarServicios();
}
function cerrarModalCita() {
  document.getElementById('modalCita').style.display = 'none';
  document.getElementById('formCita').reset();
  document.getElementById('mensajeCita').innerText = '';
}


// --- Paso 1: Servicios
let servicioSeleccionado = null;
let barberoSeleccionado = null;
let horarioSeleccionado = null;

function cargarServicios() {
  fetch('obtener_servicios.php')
    .then(res => res.json())
    .then(servicios => {
      const grid = document.getElementById('serviciosGrid');
      grid.innerHTML = '';
      servicios.forEach(serv => {
        let card = document.createElement('div');
        card.className = 'servicio-card';
        card.dataset.id = serv.id_servicio;
        card.innerHTML = `
          <strong>${serv.nombre}</strong>
          <span class="precio">$${serv.precio}</span>
          <div class="desc">${serv.descripcion ? serv.descripcion : ''}</div>
        `;
        card.onclick = function() {
          document.querySelectorAll('.servicio-card').forEach(c => c.classList.remove('selected'));
          card.classList.add('selected');
          servicioSeleccionado = serv.id_servicio;
          document.getElementById('btnPaso1').disabled = false;
        };
        grid.appendChild(card);
      });
      document.getElementById('btnPaso1').disabled = true;
      servicioSeleccionado = null;
    });
}

document.getElementById('btnPaso1').onclick = function() {
  if (!servicioSeleccionado) return alert('Selecciona un servicio');
  cargarBarberos();
  mostrarPaso(2);
};

function mostrarPaso(num) {
  document.getElementById('paso1').style.display = num === 1 ? 'block' : 'none';
  document.getElementById('paso2').style.display = num === 2 ? 'block' : 'none';
  document.getElementById('paso3').style.display = num === 3 ? 'block' : 'none';
}


// --- Paso 2: Barberos como tarjetas
function cargarBarberos() {
  fetch('obtener_barberos.php')
    .then(res => res.json())
    .then(barberos => {
      const grid = document.getElementById('barberosGrid');
      grid.innerHTML = '';
      barberos.forEach(b => {
        const foto = b.foto ? `img/${b.foto}` : 'img/default.png';
        console.log(foto); // DEBUG: Mira qué ruta imprime aquí
        let card = document.createElement('div');
        card.className = 'barbero-card';
        card.dataset.id = b.id_usuario;
        card.innerHTML = `
          <img src="${foto}" alt="${b.nombre}" class="barbero-foto"
            style="width:70px; height:70px; object-fit:cover; border-radius:50%; margin-bottom:8px;">
          <strong>${b.nombre}</strong>
        `;
        card.onclick = function() {
          document.querySelectorAll('.barbero-card').forEach(c => c.classList.remove('selected'));
          card.classList.add('selected');
          barberoSeleccionado = b.id_usuario;
          document.getElementById('btnPaso2').disabled = false;
        };
        grid.appendChild(card);
      });
      document.getElementById('btnPaso2').disabled = true;
      barberoSeleccionado = null;
    });
}


document.getElementById('btnPaso2').onclick = function() {
  if (!barberoSeleccionado) return alert('Selecciona un barbero');
  cargarHorarios();
  mostrarPaso(3);
};

function volverPaso2() { mostrarPaso(2); }
function cargarHorarios() {
  fetch(`obtener_horarios.php?id_barbero=${barberoSeleccionado}&id_servicio=${servicioSeleccionado}`)
    .then(res => res.json())
    .then(horarios => {
      const grid = document.getElementById('horariosGrid');
      grid.innerHTML = '';
      horarios.forEach(h => {
        let card = document.createElement('div');
        card.className = 'horario-card';
        card.dataset.fecha = h.fecha;
        card.dataset.hora = h.hora;
        card.innerHTML = `
          <div style="font-size:1.11rem;">
            <strong>${h.fecha}</strong><br>
            <span>${h.hora.substr(0,5)}</span>
          </div>
        `;
        card.onclick = function() {
          document.querySelectorAll('.horario-card').forEach(c => c.classList.remove('selected'));
          card.classList.add('selected');
          horarioSeleccionado = { fecha: h.fecha, hora: h.hora };
          document.getElementById('btnPaso3').disabled = false;
        };
        grid.appendChild(card);
      });
      document.getElementById('btnPaso3').disabled = true;
      horarioSeleccionado = null;
    });
}

// Agendar la cita
document.getElementById('btnPaso3').onclick = function() {
  if (!horarioSeleccionado) return alert('Selecciona un horario');
  agendarCita();
};

function agendarCita() {
  const data = new FormData();
  data.append('id_servicio', servicioSeleccionado);
  data.append('id_barbero', barberoSeleccionado);
  data.append('fecha', horarioSeleccionado.fecha);
  data.append('hora', horarioSeleccionado.hora);

  fetch('agendar_cita.php', {
    method: 'POST',
    body: data
  })
  .then(res => res.text())
  .then(txt => {
    if (txt.trim() === 'ok') {
      alert('Cita agendada correctamente');
      // Puedes recargar o mostrar un resumen aquí
      window.location.href = "dashboard_cliente.php";
    } else {
      alert(txt); // Mensaje de error
      cargarHorarios(); // Recarga horarios si hubo conflicto
    }
  });
}
</script>
</body>
</html>
