<?php
// DEBUG mientras probamos
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// lista.php – Lista de usuarios con opciones Editar / Eliminar

// 1) Conexión a la base abi_euroclean (USBWebserver usa puerto 3307)
$conexion = mysqli_connect("127.0.0.1", "root", "usbw", "abi_euroclean", 3307)
    or die("Error de conexión: " . mysqli_connect_error());

mysqli_set_charset($conexion, "utf8mb4");

// 2) Búsqueda opcional (SIN ?? porque PHP 5 no lo soporta)
$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : '';
$buscar = trim($buscar);
$buscarEsc = mysqli_real_escape_string($conexion, $buscar);

// 3) Armamos la consulta
$sql = "SELECT codigo, nombre FROM usuarios";

if ($buscarEsc !== '') {
    if (ctype_digit($buscarEsc)) {
        // Si escribe solo números: buscar por código O por nombre que contenga esos números
        $codigoInt = (int)$buscarEsc;
        $sql .= " WHERE codigo = $codigoInt OR nombre LIKE '%$buscarEsc%'";
    } else {
        // Si escribe texto: buscar por nombre
        $sql .= " WHERE nombre LIKE '%$buscarEsc%'";
    }
}

$sql .= " ORDER BY codigo";

// 4) Ejecutamos la consulta
$result = mysqli_query($conexion, $sql);

if (!$result) {
    die("❌ Error en la consulta: " . mysqli_error($conexion));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Lista de Usuarios — AbiEuroclean</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <!-- Tus estilos -->
  <link rel="stylesheet" href="/proyecto.php/estilos.css?v=3">
</head>
<body class="inicio-body">

  <div class="container py-4">

    <!-- Título + buscador -->
    <div class="card mb-4 p-3">
      <h2 class="text-center mb-2">Lista de clientes</h2>
      <p class="text-center mb-3">
        Consulta, edita o elimina los clientes registrados en la lavandería.
      </p>

      <form method="get" class="d-flex flex-wrap gap-2 justify-content-center">
        <input
          type="text"
          name="buscar"
          class="form-control w-auto"
          placeholder="Buscar por código o nombre..."
          value="<?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?>"
        >
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-magnifying-glass"></i> Buscar
        </button>
        <a href="lista.php" class="btn btn-secondary">
          Limpiar
        </a>
      </form>

      <?php if ($buscar !== ''): ?>
        <p class="text-center mt-2">
          Mostrando resultados para: <strong><?php echo htmlspecialchars($buscar, ENT_QUOTES, 'UTF-8'); ?></strong>
        </p>
      <?php endif; ?>
    </div>

    <!-- Tabla de resultados -->
    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th scope="col">Código</th>
              <th scope="col">Nombre</th>
              <th scope="col" class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
          <?php if (mysqli_num_rows($result) === 0): ?>
            <tr>
              <td colspan="3" class="text-center">
                No hay clientes que coincidan con la búsqueda.
              </td>
            </tr>
          <?php else: ?>
            <?php while ($fila = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?php echo htmlspecialchars($fila['codigo'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-center">
                  <!-- Botón Editar -->
                  <a
                    href="modificar.php?codigo=<?php echo urlencode($fila['codigo']); ?>"
                    class="btn btn-sm btn-warning btn-editar_lista me-1"
                  >
                    <i class="fa-solid fa-pen-to-square"></i> Editar
                  </a>

                  <!-- Botón Eliminar -->
                  <a
                    href="eliminar.php?codigo=<?php echo urlencode($fila['codigo']); ?>"
                    class="btn btn-sm btn-danger btn-eliminar_lista"
                    onclick="return confirm('¿Seguro que deseas eliminar este usuario?');"
                  >
                    <i class="fa-solid fa-trash-can"></i> Eliminar
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-3">
      <a class="btn btn-outline-light btn-volver" href="app.php">
        ⬅ Volver al panel
      </a>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
mysqli_close($conexion);
?>
