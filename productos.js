document.addEventListener("DOMContentLoaded", () => {
  const productos = [
    {
      id: 1,
      nombre: "Pomada Naxo’s",
      descripcion: "Pomada fijadora con acabado mate para peinados profesionales.",
      precio: 120,
      imagen: "../img/pomada.jpg"
    },
    {
      id: 2,
      nombre: "Shampoo Barbero",
      descripcion: "Shampoo natural para cuidado del cuero cabelludo y barba.",
      precio: 95,
      imagen: "../img/shampoo.jpg"
    },
    {
      id: 3,
      nombre: "Aceite para Barba",
      descripcion: "Hidrata, suaviza y fortalece la barba.",
      precio: 110,
      imagen: "../img/aceite.jpg"
    },
    {
      id: 4,
      nombre: "Cera Brillante",
      descripcion: "Cera con efecto brillo duradero y aroma fresco.",
      precio: 105,
      imagen: "../img/cera.jpg"
    },
    {
      id: 5,
      nombre: "Gel Profesional",
      descripcion: "Fijación extrema sin residuos para todo tipo de cabello.",
      precio: 99,
      imagen: "../img/gel.jpg"
    },
    {
      id: 6,
      nombre: "Aftershave Refrescante",
      descripcion: "Calma e hidrata después del afeitado.",
      precio: 85,
      imagen: "../img/aftershave.jpg"
    }
  ];

  const contenedor = document.getElementById("productos-container");

  productos.forEach(producto => {
    const card = document.createElement("div");
    card.className = "producto-card";
    card.innerHTML = `
      <img src="${producto.imagen}" alt="${producto.nombre}" />
      <h3>${producto.nombre}</h3>
      <p class="descripcion">${producto.descripcion}</p>
      <span class="precio">$${producto.precio.toFixed(2)}</span>
      <button class="btn-agregar" data-id="${producto.id}">Agregar al carrito</button>
    `;
    contenedor.appendChild(card);
  });

  contenedor.addEventListener("click", e => {
    if (e.target.classList.contains("btn-agregar")) {
      const id = parseInt(e.target.dataset.id);
      const producto = productos.find(p => p.id === id);

      let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
      carrito.push(producto);
      localStorage.setItem("carrito", JSON.stringify(carrito));

      alert(`¡${producto.nombre} agregado al carrito!`);
      actualizarContadorCarrito();
    }
  });
});
function actualizarContadorCarrito() {
  const carrito = JSON.parse(localStorage.getItem("carrito")) || [];
  const contador = document.getElementById("contador-carrito");
  if (contador) contador.textContent = carrito.length;
}

// Al cargar la página, actualizamos el contador
document.addEventListener("DOMContentLoaded", actualizarContadorCarrito);

// Al agregar al carrito, actualízalo también
contenedor.addEventListener("click", e => {
  if (e.target.classList.contains("btn-agregar")) {
    const id = parseInt(e.target.dataset.id);
    const producto = productos.find(p => p.id === id);

    let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
    carrito.push(producto);
    localStorage.setItem("carrito", JSON.stringify(carrito));

    actualizarContadorCarrito(); // actualiza al instante
    alert(`¡${producto.nombre} agregado al carrito!`);
  }
});
function actualizarContadorCarrito() {
  const carrito = JSON.parse(localStorage.getItem("carrito")) || [];
  const contador = document.getElementById("contador-carrito");
  if (contador) contador.textContent = carrito.length;
}

document.addEventListener("DOMContentLoaded", actualizarContadorCarrito);

function abrirCarritoModal() {
  const carrito = JSON.parse(localStorage.getItem("carrito")) || [];
  const lista = document.getElementById("carrito-lista");
  const totalContenedor = document.getElementById("carrito-total");

  lista.innerHTML = "";

  if (carrito.length === 0) {
    lista.innerHTML = "<p>Tu carrito está vacío 🛒</p>";
    totalContenedor.textContent = "";
  } else {
    let total = 0;

    carrito.forEach(producto => {
      const item = document.createElement("div");
      item.innerHTML = `
        <p><strong>${producto.nombre}</strong> - $${producto.precio.toFixed(2)}</p>
      `;
      lista.appendChild(item);
      total += producto.precio;
    });

    totalContenedor.textContent = `Total: $${total.toFixed(2)}`;
  }

  document.getElementById("carrito-modal").style.display = "block";
}

function cerrarCarritoModal() {
  const modal = document.getElementById("carrito-modal");
  modal.style.display = "none";
}

function actualizarContadorCarrito() {
  const carrito = JSON.parse(localStorage.getItem("carrito")) || [];
  const contador = document.getElementById("contador-carrito");
  if (contador) contador.textContent = carrito.length;
}

document.addEventListener("DOMContentLoaded", actualizarContadorCarrito);

// Opcional: cerrar modal al hacer clic fuera del contenido
window.onclick = function(event) {
  const modal = document.getElementById("carrito-modal");
  if (event.target === modal) {
    modal.style.display = "none";
  }
};
function vaciarCarrito() {
  if (confirm("¿Estás seguro de que deseas vaciar el carrito?")) {
    localStorage.removeItem("carrito");
    actualizarContadorCarrito();
    abrirCarritoModal(); // refrescar vista
  }
}

function irAPagar() {
  const carrito = JSON.parse(localStorage.getItem("carrito")) || [];
  if (carrito.length === 0) {
    alert("Tu carrito está vacío 😅");
    return;
  }

  // Aquí puedes redirigir a una página de checkout si la tienes
  // Por ahora, solo mostramos un mensaje:
  alert("Gracias por tu compra ❤️\nMuy pronto te contactaremos para el pago.");
  localStorage.removeItem("carrito");
  cerrarCarritoModal();
  actualizarContadorCarrito();
}
