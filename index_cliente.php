<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>AbiEuroclean — Lavandería</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (ICONOS WhatsApp / Instagram / TikTok) -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <!-- Tu CSS: OJO, sin /proyecto.php delante -->
  <link rel="stylesheet" href="estilos.css?v=3">
</head>
<body class="inicio-body">

  <!-- NAV PÚBLICO -->
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark main-header">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
          <img src="img/logo.png" alt="Logo" width="60" height="60" class="rounded-circle me-2">
          <span>AbiEuroclean</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a href="#inicio"  class="nav-link">Inicio</a></li>
            <li class="nav-item"><a href="#servicios" class="nav-link">Servicios</a></li>
            <li class="nav-item"><a href="#leyenda-servicios" class="nav-link">Leyenda</a></li>
            <li class="nav-item"><a href="#ubicacion"    class="nav-link">Mapa</a></li>
            <li class="nav-item"><a href="#contacto" class="nav-link">Contacto</a></li>
            <li class="nav-item">
              <a href="login.php" class="nav-link fw-bold">
                Ingresar al sistema
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- SECCIÓN INICIO / BANNER -->
  <section id="inicio" class="banner-abieuroclean">
    <div class="banner-wrapper">
      <div class="banner-text">
        <h1>ABIEUROCLEAN</h1>
        <h3>Servicio de lavandería</h3>
        <p>Lavado en seco, lavado por libras, planchado, cobijas, tapetes, vestidos de fiesta y más.</p>
        <p class="banner-contacto">
          <strong>Domicilios:</strong><br>
          📱 311 471 1150 · 313 551 4435 - 3027380400<br>
          📍 Carrera 9 # 62-06 · Bogotá D.C.
             <div class="col-md-4 text-md-end text-center footer-right">
          <div class="footer-contact">
            <div class="footer-phone">
              <i class="fa-solid fa-phone"></i>
              llamanos o escribe para atendente!!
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

        </p>
        <a href="login.php" class="btn-entrar">
          🔐 Ingresar al sistema de clientes
        </a>
      </div>
      <div class="banner-image-box">
        <img src="img/banner.png" alt="Banner AbiEuroclean" class="banner-image">
      </div>
    </div>
  </section>

 
<!-- SECCIÓN SERVICIOS -->
<section id="servicios" class="section-servicios">
  <div class="container">

    <div class="servicios-header text-center mb-4">
      <h2>Nuestros servicios</h2>
      <p>
        En <strong>AbiEuroclean</strong> cuidamos tus prendas como si fueran nuestras.
        Estos son algunos de los servicios que ofrecemos:
      </p>
    </div>

    <div class="row g-4 servicios-grid">

      <!-- Servicio 1 -->
      <div class="col-md-4">
        <div class="servicio-card">
          <div class="servicio-icon">
            <i class="fa-solid fa-shirt"></i>
          </div>
          <h3>Lavado por libras</h3>
          <p>
            Ideal para tu ropa del día a día. Lavado, secado y doblado con productos de excelente calidad.
          </p>
        </div>
      </div>

      <!-- Servicio 2 -->
      <div class="col-md-4">
        <div class="servicio-card">
          <div class="servicio-icon">
            <i class="fa-solid fa-spray-can-sparkles"></i>
          </div>
          <h3>Lavado en seco</h3>
          <p>
            Especial para prendas delicadas como blazers, abrigos, sedas y material de cuidado especial.
          </p>
        </div>
      </div>

      <!-- Servicio 3 -->
  <div class="col-md-4">
  <div class="servicio-card">
    <div class="servicio-icon">
      <i class="fa-solid fa-shirt"></i>
    </div>
    <h3>Planchado profesional</h3>
    <p>
      Tu ropa lista para usar: camisas, pantalones y vestidos sin una sola arruga.
    </p>
  </div>
</div>

      <!-- Servicio 4 -->
      <div class="col-md-4">
        <div class="servicio-card">
          <div class="servicio-icon">
            <i class="fa-solid fa-pump-soap"></i>
          </div>
          <h3>Tinturado y cuidado especial</h3>
          <p>
            Renovamos el color de tus prendas y les damos una segunda vida con procesos especializados.
          </p>
        </div>
      </div>

      <!-- Servicio 5 -->
      <div class="col-md-4">
        <div class="servicio-card">
          <div class="servicio-icon">
            <i class="fa-solid fa-rug"></i>
          </div>
          <h3>Cobijas, edredones y tapetes</h3>
          <p>
            Lavado profundo de cobijas, plumones, cortinas y tapetes para un hogar más limpio.
          </p>
        </div>
      </div>

      <!-- Servicio 6 -->
      <div class="col-md-4">
        <div class="servicio-card">
          <div class="servicio-icon">
            <i class="fa-solid fa-person-dress"></i>
          </div>
          <h3>Vestidos de fiesta</h3>
          <p>
            Cuidado especial para vestidos de gala, trajes elegantes y prendas de ocasión.
          </p>
        </div>
      </div>

    </div>

    <div class="servicios-domicilios text-center mt-4">
      <p>
        <i class="fa-solid fa-motorcycle"></i>
        <strong>Domicilios disponibles</strong> en Chapinero y alrededores.
        Agenda tu recogida por WhatsApp:
        <a href="https://wa.me/573114711150" target="_blank">311 471 1150</a>.
      </p>
    </div>

  </div>
</section>

    <div class="inicio-container text-center">
    <div id="carouselExample" class="carousel slide shadow-lg" data-bs-ride="carousel">
      <div class="carousel-inner rounded-4">

        <div class="carousel-item active">
          <img src="img/lavanderia5.jpg" class="d-block w-100" alt="AbiEuroclean Lavandería">
          <div class="carousel-caption">
            <h5>Control de clientes</h5>
            <p>Administra los datos de tus usuarios de forma rápida.</p>
          </div>
        </div>

        <div class="carousel-item">
          <img src="img/tapetes.jpg" class="d-block w-100" alt="Gestión organizada">
          <div class="carousel-caption">
            <h5>Gestión organizada</h5>
            <p>Registra, busca y administra información sin perder detalle.</p>
          </div>
        </div>

        <div class="carousel-item">
          <img src="img/lavanderia3.jpg" class="d-block w-100" alt="Reportes">
          <div class="carousel-caption">
            <h5>Reportes claros</h5>
            <p>Genera datos para entender mejor tus clientes.</p>
          </div>
        </div>

        <div class="carousel-item">
          <img src="img/lavanderia7.jpg" class="d-block w-100" alt="Flujo completo">
          <div class="carousel-caption">
            <h5>Flujo completo</h5>
            <p>Ingresa usuarios y lleva el control centralizado.</p>
          </div>
        </div>

      </div>

      <button class="carousel-control-prev" type="button"
              data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button"
              data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>


 <!-- LEYENDA DE SERVICIOS -->
<section id="leyenda-servicios" class="leyenda-servicios container my-5">
  <h2 class="text-center mb-4">Nuestros Servicios</h2>

  <div class="row g-4 justify-content-center">

    <!-- Servicio -->
    <div class="col-6 col-md-4 col-lg-2 text-center service-item">
      <div class="service-icon"><i class="fa-solid fa-soap"></i></div>
      <p>Lavado profesional</p>
    </div>

    <div class="col-6 col-md-4 col-lg-2 text-center service-item">
      <div class="service-icon"><i class="fa-solid fa-shirt"></i></div>
      <p>Planchado perfecto</p>
    </div>

    <div class="col-6 col-md-4 col-lg-2 text-center service-item">
      <div class="service-icon"><i class="fa-solid fa-spray-can-sparkles"></i></div>
      <p>Tintorería especial</p>
    </div>

    <div class="col-6 col-md-4 col-lg-2 text-center service-item">
      <div class="service-icon"><i class="fa-solid fa-bed"></i></div>
      <p>Cobijas y hogar</p>
    </div>

    <div class="col-6 col-md-4 col-lg-2 text-center service-item">
      <div class="service-icon"><i class="fa-solid fa-shoe-prints"></i></div>
      <p>Calzado & Accesorios</p>
    </div>

    <div class="col-6 col-md-4 col-lg-2 text-center service-item">
      <div class="service-icon"><i class="fa-solid fa-scissors"></i></div>
      <p>Sastrería ligera</p>
    </div>

  </div>
</section>


 <!-- SECCIÓN MAPA / UBICACIÓN -->
<section id="ubicacion" class="section-mapa">
  <div class="container">
    <div class="row g-4 align-items-center">

      <!-- Columna: Mapa -->
      <div class="col-md-7">
        <div class="mapa-wrapper">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.722597110876!2d-74.064!3d4.645!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f9a39f4c1f3d9%3A0x0000000000000000!2sCra.%209%20%2362-06%2C%20Bogot%C3%A1!5e0!3m2!1ses-419!2sco!4v1700000000000"
            width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>

      <!-- Columna: Info de contacto -->
      <div class="col-md-5">
        <div class="mapa-info">
          <h2>¿Dónde estamos?</h2>
          <p>
            <strong>AbiEuroclean · Servicio de lavandería</strong><br>
            Carrera 9 # 62-06 · Chapinero, Bogotá D.C.
          </p>
          <p>
            <i class="fa-solid fa-clock"></i>
            <strong>Horario:</strong><br>
            Lunes a sábado · 8:00 a.m. – 7:00 p.m.
          </p>
          <p>
            <i class="fa-solid fa-phone"></i>
            <strong>Teléfonos:</strong><br>
            311 471 1150 · 3027380400 · 313 551 4435
          </p>

          <div class="mapa-contacto-btns">
            <a href="https://wa.me/573114711150" target="_blank" class="btn-mapa whatsapp">
              <i class="fa-brands fa-whatsapp"></i> Escribir por WhatsApp
            </a>
            <a href="https://maps.app.goo.gl/" target="_blank" class="btn-mapa maps">
              <i class="fa-solid fa-location-arrow"></i> Abrir en Google Maps
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- ============================
      SECCIÓN CONTACTO
============================= -->
<section id="contacto" class="contacto-section">
  <div class="container my-5">
    <div class="row g-4 align-items-center">

      <!-- COLUMNA 1 — INFORMACIÓN -->
      <div class="col-md-6">
        <div class="contacto-info">
          <h2>Contáctanos</h2>
          <p>Estamos para ayudarte. Escríbenos o llámanos para cualquier consulta.</p>

          <div class="contacto-item">
            <i class="fa-solid fa-phone"></i>
            <div>
              <strong>Teléfonos:</strong><br>
              302 738 0400 <br>
              311 471 1150 <br>
              313 551 4435
            </div>
          </div>

          <div class="contacto-item">
            <i class="fa-solid fa-location-dot"></i>
            <div>
              <strong>Dirección:</strong><br>
              Carrera 9 # 62-06 · Chapinero, Bogotá D.C.
            </div>
          </div>

          <!-- Redes sociales -->
          <div class="contacto-redes">
            <span>Síguenos:</span>
            <div class="contacto-icons">
              <a href="https://wa.me/573027380400" target="_blank" class="contacto-circle whatsapp">
                <i class="fa-brands fa-whatsapp"></i>
              </a>
              <a href="https://instagram.com/abieuroclean" target="_blank" class="contacto-circle instagram">
                <i class="fa-brands fa-instagram"></i>
              </a>
              <a href="https://tiktok.com" target="_blank" class="contacto-circle tiktok">
                <i class="fa-brands fa-tiktok"></i>
              </a>
            </div>
          </div>

        </div>
      </div>

      <!-- COLUMNA 2 — FORMULARIO -->
      <div class="col-md-6">
        <form id="contacto-form"
              class="contacto-form"
              method="POST"
              action="/proyecto.php/guardar_contacto.php">

          <h4>Envíanos un mensaje</h4>

          <input type="text" name="nombre" placeholder="Tu nombre" required>
          <input type="email" name="correo" placeholder="Correo electrónico" required>
          <textarea name="mensaje" placeholder="Escribe tu mensaje..." rows="4" required></textarea>

          <button type="submit">Enviar mensaje</button>
        </form>
      </div>

    </div>
  </div>
</section>

    </div>
  </div>
</section>


  

  <!-- FOOTER (el mismo universal que ya hicimos) -->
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
          <small>© <span id="anio"></span> AbiEuroclean · Desarrollado por <strong>Cesar Bedoya</strong></small>
        </div>
        <div class="col-md-4 text-md-end text-center footer-right">
          <div class="footer-contact">
            <div class="footer-phone">
              311 471 1150 · 313 551 4435
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
    document.getElementById('anio').textContent = new Date().getFullYear();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  document.getElementById('contacto-form').addEventListener('submit', function (e) {
    // NO hacemos preventDefault, dejamos que el formulario se envíe normal a PHP

    const nombre  = this.nombre.value;
    const correo  = this.correo.value;
    const mensaje = this.mensaje.value;

    const telefonoWhatsApp = '573114711150'; // Ej: 573001234567

    const texto = encodeURIComponent(
      `Hola, soy ${nombre} (${correo}).\nQuisiera más información sobre sus servicios.\n\nMensaje:\n${mensaje}`
    );

    const urlWhatsApp = `https://wa.me/${telefonoWhatsApp}?text=${texto}`;

    // Abrir WhatsApp en una nueva pestaña
    window.open(urlWhatsApp, '_blank');
  });
</script>

</body>
</html>
