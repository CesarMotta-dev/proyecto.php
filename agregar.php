<?php
// agregar.php – Insertar usuario en la base de datos

$mensaje = "";
$tipo = ""; // success | error

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Conexión (USBWebserver usa puerto 3307)
    $conexion = mysqli_connect("127.0.0.1", "root", "usbw", "abi_euroclean", 3307)
        or die("❌ Error de conexión: " . mysqli_connect_error());

    mysqli_set_charset($conexion, "utf8mb4");

    // PHP 5 NO soporta "??"
    $codigo = isset($_POST["codigo"]) ? trim($_POST["codigo"]) : "";
    $nombre = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";

    if ($codigo === "" || $nombre === "") {
        $mensaje = "⚠️ Todos los campos son obligatorios.";
        $tipo = "error";

    } elseif (!is_numeric($codigo)) {
        $mensaje = "⚠️ El código debe ser numérico.";
        $tipo = "error";

    } else {

        $codigoInt = intval($codigo);
        $nombreEsc = mysqli_real_escape_string($conexion, $nombre);

        $sql = "INSERT INTO usuarios (codigo, nombre) VALUES ($codigoInt, '$nombreEsc')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "✅ Usuario registrado correctamente.";
            $tipo = "success";
        } else {
            $mensaje = "❌ Error al registrar usuario: " . mysqli_error($conexion);
            $tipo = "error";
        }
    }

    mysqli_close($conexion);
}
?>

<div class="container">

  <div class="card mb-4">
    <h2 class="text-center">Registrar nuevo cliente</h2>
    <p class="text-center">
      Ingresa el código y nombre del cliente que deseas registrar.
    </p>
  </div>

  <?php if ($mensaje): ?>
    <div class="card">
      <p class="alert <?php echo $tipo; ?>"><?php echo $mensaje; ?></p>
    </div>
  <?php endif; ?>

  <div class="card mb-4">
    <form id="form-agregar-usuario" method="POST"
          onsubmit="return enviarAgregar(event, this)">
      
      <label for="codigo">Código:</label>
      <input type="text" id="codigo" name="codigo" required>

      <label for="nombre">Nombre:</label>
      <input type="text" id="nombre" name="nombre" required>

      <input type="submit" value="Registrar">
    </form>
  </div>
</div>

<script>
// AJAX para que funcione dentro del panel
function enviarAgregar(e, form) {
    e.preventDefault();

    const datos = new FormData(form);

    fetch('agregar.php', {
      method: 'POST',
      body: datos
    })
    .then(r => r.text())
    .then(html => {
        document.getElementById('contenido').innerHTML = html;
    });

    return false;
}
</script>
