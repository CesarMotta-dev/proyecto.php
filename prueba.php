<?php
header('Content-Type: text/html; charset=utf-8');

// Datos de conexión
$conexion = mysqli_connect("127.0.0.1", "root", "usbw", "abi_euroclean", 3307)
    or die("Error de conexión: " . mysqli_connect_error());


if (!$conexion) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}

echo "✅ Conexión exitosa a la base de datos <b>$db</b><br>";

// Verificar si la base responde con una consulta
$resultado = mysqli_query($conexion, "SHOW TABLES");
if ($resultado) {
    echo "📋 Tablas en la base de datos:<br>";
    while ($tabla = mysqli_fetch_row($resultado)) {
        echo "- " . htmlspecialchars($tabla[0]) . "<br>";
    }
} else {
    echo "⚠️ Error al listar tablas: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>
