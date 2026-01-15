<?php
// eliminar.php — Buscar y luego eliminar por código o nombre

$resultados = [];
$mensaje = "";
$tipoMensaje = "";
$eliminado = false;

// Si viene confirmación final
if (isset($_POST["confirmar"]) && isset($_POST["codigo"])) {

    $codigo = trim($_POST["codigo"]);

    // Conexión
    $conexion = mysqli_connect("127.0.0.1", "root", "usbw", "abi_euroclean")
        or die("❌ Error de conexión");
    mysqli_set_charset($conexion, "utf8mb4");

    $codigoEsc = mysqli_real_escape_string($conexion, $codigo);

    $sql = "DELETE FROM usuarios WHERE codigo='$codigoEsc'";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "✅ Usuario con código <strong>$codigo</strong> fue eliminado correctamente.";
        $tipoMensaje = "success";
        $eliminado = true;
    } else {
        $mensaje = "❌ Error al eliminar usuario: " . mysqli_error($conexion);
        $tipoMensaje = "error";
    }

    mysqli_close($conexion);
}

// Si viene búsqueda
elseif (isset($_POST["buscar"]) && trim($_POST["buscar"]) !== "") {

    $buscar = trim($_POST["buscar"]);

    // Conexión
    $conexion = mysqli_connect("127.0.0.1", "root", "", "abi_euroclean")
        or die("❌ Error de conexión");
    mysqli_set_charset($conexion, "utf8mb4");

    $buscarEsc = mysqli_real_escape_string($conexion, $buscar);

    // Si es número → buscar también por código exacto
    if (is_numeric($buscar)) {
        $sql = "
            SELECT codigo, nombre
            FROM usuarios
            WHERE codigo = $buscar
               OR nombre LIKE '%$buscarEsc%'
            ORDER BY codigo
        ";
    } else {
        // Solo nombre
        $sql = "
            SELECT codigo, nombre
            FROM usuarios
            WHERE nombre LIKE '%$buscarEsc%'
            ORDER BY codigo
        ";
    }

    $query = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($query) > 0) {

        while ($fila = mysqli_fetch_assoc($query)) {
            $resultados[] = $fila;
        }

        $mensaje = "🔍 Resultados encontrados: " . count($resultados);
        $tipoMensaje = "success";

    } else {
        $mensaje = "⚠️ No se encontraron usuarios para: <strong>$buscar</strong>";
        $tipoMensaje = "error";
    }

    mysqli_close($conexion);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Eliminar usuario</title>
  <link rel="stylesheet" href="/proyecto.php/estilos.css?v=2">
</head>
<body class="inicio-body">

<div class="container">

  <!-- Card de búsqueda -->
  <div class="card">
    <h2 class="text-center">Eliminar Usuario</h2>
    <p class="text-center">Busca por <strong>código</strong> o por <strong>nombre</strong>.</p>

    <form method="post" action="eliminar.php">
      <label><strong>Buscar:</strong></label>
      <input type="text" name="buscar" required placeholder="Ej: 1030 o Camila">
      <input type="submit" value="Buscar">
    </form>
  </div>

  <!-- Mensajes -->
  <?php if ($mensaje): ?>
    <div class="card mt-3">
      <p class="alert <?php echo $tipoMensaje; ?>"><?php echo $mensaje; ?></p>
    </div>
  <?php endif; ?>

  <!-- Resultados encontrados -->
  <?php if (count($resultados) > 0 && !$eliminado): ?>
    <div class="card mt-3">
      <h3>Selecciona un usuario para eliminar:</h3>

      <table>
        <thead>
          <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($resultados as $u): ?>
            <tr>
              <td><?php echo $u["codigo"]; ?></td>
              <td><?php echo htmlspecialchars($u["nombre"]); ?></td>
              <td>
                <!-- Botón para confirmar eliminación -->
                <form method="post" action="eliminar.php" style="display:inline;">
                  <input type="hidden" name="codigo" value="<?php echo $u["codigo"]; ?>">
                  <input type="hidden" name="confirmar" value="1">
                  <button type="submit" class="btn-eliminar_lista"
                          onclick="return confirm('¿Eliminar a <?php echo htmlspecialchars($u['nombre']); ?>?');">
                    Eliminar
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    </div>
  <?php endif; ?>

  <br>
 
    <div style="margin-top:15px;">
      <a class="btn-volver" href="app.php">Volver al panel</a>
    </div>

</div>

</body>
</html>
