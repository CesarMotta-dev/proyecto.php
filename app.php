<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel — AbiEuroclean</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <!-- Tus estilos -->
  <link rel="stylesheet" href="/proyecto.php/estilos.css?v=3">
</head>
<body class="inicio-body">

  <!-- NAVBAR INTERNO -->
  <nav class="navbar navbar-expand-lg navbar-dark main-header">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="img/logo.png" width="36" height="36" class="rounded-circle me-2" alt="Logo">
        <span>AbiEuroclean</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto">

          <!-- PANEL -->
          <li class="nav-item">
            <a href="#" class="nav-link" onclick="return cargarVista(event, 'inicio.php')">
              <i class="fa-solid fa-house"></i> Panel
            </a>
          </li>

          <!-- REGISTRAR CLIENTE -->
          <li class="nav-item">
            <a href="#" class="nav-link" onclick="return cargarVista(event, 'agregar.php')">
              <i class="fa-solid fa-user-plus"></i> Registrar cliente
            </a>
          </li>

          <!-- LISTA DE CLIENTES -->
          <li class="nav-item">
            <a href="#" class="nav-link" onclick="return cargarVista(event, 'lista.php')">
              <i class="fa-solid fa-list"></i> Lista de clientes
            </a>
          </li>

          <!-- BUSCAR CLIENTE -->
          <li class="nav-item">
            <a href="#" class="nav-link" onclick="return cargarVista(event, 'buscar.php')">
              <i class="fa-solid fa-magnifying-glass"></i> Buscar cliente
            </a>
          </li>

          <!-- CERRAR SESIÓN -->
          <li class="nav-item">
            <a href="logout.php" class="nav-link">
              <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
            </a>
          </li>

        </ul>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <main class="container my-4">
    <div id="contenido">
      <!-- Vista por defecto: mensaje de bienvenida -->
      <div class="card p-4">
        <h2 class="text-center mb-3">Bienvenida al gestor de lavandería, Abi</h2>
        <p class="text-center mb-0">
          Desde este panel puedes gestionar los clientes de la lavandería.
          Usa el menú superior para <strong>registrar, listar, buscar o eliminar</strong> usuarios.
        </p>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container">
      <div class="row align-items-center gy-3">

        <div class="col-md-4 text-md-start text-center">
          <div class="footer-brand d-flex justify-content-md-start justify-content-center align-items-center gap-2">
            <img src="img/logo.png" alt="AbiEuroclean" class="footer-logo">
            <div>
              <div class="footer-brand-title">AbiEuroclean</div>
              <div class="footer-brand-sub">Servicio de lavandería</div>
            </div>
          </div>
        </div>

        <div class="col-md-4 text-center footer-middle">
          <small>
            © <span id="anio"></span> AbiEuroclean ·
            Desarrollado por <strong>Cesar Bedoya</strong>
          </small>
        </div>

        <div class="col-md-4 text-md-end text-center footer-right">
          <div class="footer-contact">
            <div class="footer-phone">
              <i class="fa-solid fa-phone"></i>
              311 471 1150 · 313 551 4435
            </div>
            <div class="footer-social">
              <a href="https://wa.me/573114711150" target="_blank"
                 class="footer-social-circle whatsapp" title="WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
              </a>
              <a href="https://instagram.com/abieuroclean" target="_blank"
                 class="footer-social-circle instagram" title="Instagram">
                <i class="fa-brands fa-instagram"></i>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </footer>

  <!-- JS DEL PANEL -->
  <script>
    // Engancha formularios que estén dentro de #contenido
    function engancharFormularios() {
      const cont = document.getElementById('contenido');
      if (!cont) return;

      // ---------- FORM AGREGAR USUARIO ----------
      const formAgregar = cont.querySelector('#form-agregar-usuario');
      if (formAgregar) {
        formAgregar.addEventListener('submit', function (e) {
          e.preventDefault();

          const datos = new FormData(formAgregar);

          fetch('agregar.php', {
            method: 'POST',
            body: datos
          })
          .then(res => res.text())
          .then(html => {
            cont.innerHTML = html;
            engancharFormularios();

            const y = cont.getBoundingClientRect().top + window.pageYOffset - 90;
            window.scrollTo({ top: y, behavior: 'smooth' });
          })
          .catch(err => {
            console.error(err);
            cont.innerHTML = "<p class='alert error'>Error al registrar el usuario.</p>";
          });
        });
      }

      // ---------- FORM BUSCAR USUARIO ----------
      const formBuscar = cont.querySelector('#form-buscar-usuario');
      if (formBuscar) {
        formBuscar.addEventListener('submit', function (e) {
          e.preventDefault();

          const valor = formBuscar.buscar.value.trim();
          if (!valor) return;

          fetch('buscar.php?buscar=' + encodeURIComponent(valor))
            .then(res => res.text())
            .then(html => {
              cont.innerHTML = html;
              engancharFormularios();   // por si vuelve a pintar el formulario

              const y = cont.getBoundingClientRect().top + window.pageYOffset - 90;
              window.scrollTo({ top: y, behavior: 'smooth' });
            })
            .catch(err => {
              console.error(err);
              cont.innerHTML = "<p class='alert error'>Error al buscar el usuario.</p>";
            });
        });
      }
    }

    // Cargar vistas dentro de #contenido
    function cargarVista(event, vista) {
      if (event) {
        event.preventDefault();
      }

      const contenedor = document.getElementById('contenido'); // 👈 ID CORRECTO
      if (!contenedor) {
        console.error('No existe el contenedor con id "contenido"');
        return false;
      }

      contenedor.innerHTML = '<p class="p-3">Cargando vista <b>' + vista + '</b>...</p>';

      fetch(vista, { cache: 'no-store' })
        .then(function(response) {
          if (!response.ok) {
            throw new Error('Error HTTP: ' + response.status);
          }
          return response.text();
        })
        .then(function(html) {
          contenedor.innerHTML = html;
          // Por si la nueva vista trae formularios
          engancharFormularios();
        })
        .catch(function(error) {
          contenedor.innerHTML =
            '<div style="color:red; padding:1rem;">' +
            'Error al cargar la vista <b>' + vista + '</b>: ' + error.message +
            '</div>';
        });

      return false; // evita que el enlace haga scroll al #
    }

    // Al cargar la página, engancha formularios (por si los hay en la vista inicial)
    document.addEventListener('DOMContentLoaded', engancharFormularios);
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
