<?php

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $mensaje = $_POST['mensaje'];

    // Opcional: validar datos vacíos
    if(empty($nombre) || empty($correo) || empty($mensaje)){
        die("Faltan datos en el formulario.");
    }

    // Enviar correo
    $to = "bedoyamotta@gmail.com";
    $subject = "Nuevo mensaje desde el formulario";
    $body = "Nombre: $nombre\nCorreo: $correo\nMensaje:\n$mensaje";

    mail($to, $subject, $body);

    echo "<h2>Mensaje enviado correctamente 😊</h2>";
}
?>
