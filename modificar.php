<?php
// modificar.php – Editar usuario por código

// Conexión
$conexion = mysqli_connect("127.0.0.1", "root", "usbw", "abi_euroclean", 3307)
    or die("Error de conexión: " . mysqli_connect_error());
mysqli_set_charset($conexion, "utf8mb4");

$mensaje = "";
$error = "";
$usuario = null;

// ===== 1) SI HAY POST → ACTUALIZAR =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $codigo = isset($_POST['codigo']) ? trim($_POST['codigo']) : '';
  $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';

  if ($codigo === '' || $nombre === '') {
    $error = "Código y nombre son obligatorios.";
  } elseif (!is_numeric($codigo)) {
    $error = "El código debe ser numérico.";
  } else {

    $codigoInt = intval($codigo);
    $nombreEsc = mysqli_real_escape_string($conexion, $nombre);

    $sql = "UPDATE usuarios SET nombre='$nombreEsc' WHERE codigo=$codigoInt";

    if (mysqli_query($conexion, $sql)) {
      if (mysqli_affected_rows($conexion) > 0) {
        $mensaje = "✅ Usuario actualizado correctamente.";
      } else {
        $mensaje = "ℹ No hubo cambios o el usuario no existe.";
      }
    } else {
      $error = "❌ Error al actualizar: " . mysqli_error($conexion);
    }
  }
}

// ===== 2) SI HAY GET → CARGAR DATOS =====
$codigoGet = isset($_GET['codigo']) ? trim($_GET['codigo']) : '';

if ($codigoGet !== '' && is_numeric($codigoGet)) {
  $codigoInt = intval($codigoGet);
  $sql = "SELECT codigo, nombre FROM usuarios WHERE codigo=$codigoInt LIMIT 1";
  $res = mysqli_query($conexion, $sql);

  if ($res && mysqli_num_rows($res) === 1) {
    $usuario = mysqli_fetch_assoc($res);
  } else {
    $error = "⚠️ No se encontró el usuario con código $codigoInt.";
  }
} elseif ($codigoGet !== '') {
  $error = "El código proporcionado no es válido.";
}

mysqli_close($conexion);
?>

<!-- ======== VISTA INTERNA PARA EL PANEL ======== -->

<div class="card mb-3 p-3">
  <h2 class="text-center">Modificar usuario</h2>
  <p class="text-center">Actualiza el nombre del cliente registrado.</p>
</div>

<?php if ($mensaje): ?>
  <p class="alert success"><?php echo $mensaje; ?></p>
<?php endif; ?>

<?php if ($error): ?>
  <p class="alert error"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($usuario): ?>
  <div class="card p-3">
    <form method="post" onsubmit="return enviarFormularioModificar(event, this)">
      <label><strong>Código:</strong></label>
      <input type="text" name="codigo" value="<?php echo $usuario['codigo']; ?>" readonly>

      <label><strong>Nombre:</strong></label>
      <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>

      <input type="submit" value="Guardar cambios">
    </form>
  </div>

  <script>
    // Hace que el POST se cargue dentro del panel dinámico
    function enviarFormularioModificar(e, form) {
      e.preventDefault();

      const datos = new FormData(form);

      fetch('modificar.php', {
        method: 'POST',
        body: datos
      })
      .then(res => res.text())
      .then(html => {
        document.getElementById('contenido').innerHTML = html;
      });

      return false;
    }
  </script>

<?php else: ?>
  <div class="card p-3">
    <p>No se ha cargado ningún usuario para modificar.</p>
  </div>
<?php endif; ?>

<button class="btn btn-secondary mt-3" onclick="return cargarVista(event, 'lista.php')">
  ⬅ Volver a la lista
</button>
<button class="btn btn-outline-light mt-1" onclick="return cargarVista(event, 'inicio.php')">
  Inicio
</button>
