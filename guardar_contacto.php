<?php
// guardar_contacto.php – Guarda mensaje y muestra vista de resultado

// 1. Verificar método
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido");
}

// 2. Conexión (ajusta puerto solo si es necesario)
$conexion = mysqli_connect("127.0.0.1", "root", "usbw", "abi_euroclean")
    or die("❌ Error de conexión: " . mysqli_connect_error());

mysqli_set_charset($conexion, "utf8mb4");

// 3. Recibir datos
$nombre  = isset($_POST["nombre"])  ? trim($_POST["nombre"])  : '';
$correo  = isset($_POST["correo"])  ? trim($_POST["correo"])  : '';
$mensaje = isset($_POST["mensaje"]) ? trim($_POST["mensaje"]) : '';

$estado = "error";
$textResultado = "";

if ($nombre === '' || $correo === '' || $mensaje === '') {
    $textResultado = "⚠️ Todos los campos son obligatorios.";
} else {
    $nombreEsc  = mysqli_real_escape_string($conexion, $nombre);
    $correoEsc  = mysqli_real_escape_string($conexion, $correo);
    $mensajeEsc = mysqli_real_escape_string($conexion, $mensaje);

    $sql = "INSERT INTO contacto (nombre, correo, mensaje)
            VALUES ('$nombreEsc', '$correoEsc', '$mensajeEsc')";

    if (mysqli_query($conexion, $sql)) {
        $estado = "ok";
        $textResultado = "✅ Tu mensaje ha sido enviado y guardado correctamente.";
    } else {
        $textResultado = "❌ Error al guardar el mensaje: " . mysqli_error($conexion);
    }
}

mysqli_close($conexion);

// 4. Preparar link de WhatsApp (solo si estuvo OK)
$telefono = "573027380400"; // Cambia aquí el número de AbiEuroclean
$textoWhats = urlencode("Nuevo mensaje desde la web:\n\nNombre: $nombre\nCorreo: $correo\nMensaje: $mensaje");
$whatsURL = "https://wa.me/$telefono?text=$textoWhats";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Contacto — AbiEuroclean</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Tus estilos -->
  <link rel="stylesheet" href="/proyecto.php/estilos.css?v=3">

  <style>
    body {
      background: #021526;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }
    .resultado-card {
      max-width: 500px;
      width: 100%;
      background: #ffffff;
      color: #333;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.4);
      text-align: center;
    }
    .resultado-card h2 {
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="resultado-card">
    <h2>Contacto AbiEuroclean</h2>

    <p style="font-size:1rem;">
      <?php echo $textResultado; ?>
    </p>

    <?php if ($estado === "ok"): ?>
      <p class="mt-3">
        En unos momentos uno de nuestros colaboradores se pondrá en contacto contigo.
      </p>

      <div class="d-flex flex-column gap-2 mt-4">
        <!-- Botón abrir WhatsApp -->
        <a href="<?php echo $whatsURL; ?>" target="_blank" class="btn btn-success w-100">
          Abrir conversación en WhatsApp
        </a>

        <!-- Botón volver -->
        <a href="index_cliente.php#contacto" class="btn btn-secondary w-100">
          Volver a la página principal
        </a>
      </div>
    <?php else: ?>
      <div class="mt-4">
        <a href="index_cliente.php#contacto" class="btn btn-secondary w-100">
          Volver y corregir datos
        </a>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
