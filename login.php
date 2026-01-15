<?php
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // USBWebserver usa PHP 5 → NO soporta ??
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $clave   = isset($_POST['clave']) ? trim($_POST['clave']) : '';

    $USUARIO_PERMITIDO = "abi";
    $CLAVE_PERMITIDA   = "lavanderia2024";

    if ($usuario === $USUARIO_PERMITIDO && $clave === $CLAVE_PERMITIDA) {
        $_SESSION['usuario'] = $usuario;
        header("Location: app.php");
        exit;
    } else {
        $error = "⚠️ Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login — AbiEuroclean</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/proyecto.php/estilos.css?v=3">

  <style>
    .login-body {
      background: linear-gradient(135deg, #0b4b88, #021526);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
    }
    .login-card {
      max-width: 420px;
      padding: 30px;
      border-radius: 15px;
      background: #ffffff;
      color: #333;
      box-shadow: 0 6px 20px rgba(0,0,0,0.35);
    }
    .login-logo {
      width: 85px;
      height: 85px;
      border-radius: 50%;
      margin-bottom: 15px;
      object-fit: cover;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
  </style>

</head>
<body class="login-body">

  <div class="login-card">

    <img src="img/logo.png" class="login-logo" alt="Logo AbiEuroclean">

    <h2>Ingreso al sistema</h2>
    <p style="font-size:0.9rem;">
      Panel administrativo de <strong>AbiEuroclean</strong>
    </p>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <label for="usuario">Usuario:</label>
      <input type="text" id="usuario" name="usuario" required class="form-control mb-2">

      <label for="clave">Contraseña:</label>
      <input type="password" id="clave" name="clave" required class="form-control mb-3">

      <input type="submit" value="Entrar" class="btn btn-primary w-100">
    </form>

    <a href="index_cliente.php" style="margin-top:10px; display:block;">⬅ Volver al inicio</a>

  </div>

</body>
</html>
