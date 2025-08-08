<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $mensaje = $_POST["mensaje"];
    
    // Aquí puedes guardar en base de datos o enviar correo
    echo "<h3>Gracias, $nombre. Hemos recibido tu mensaje.</h3>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contacto - PercuLatino</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <h1>Contacto</h1>
  <form method="post" action="contacto.php">
    <input type="text" name="nombre" placeholder="Tu nombre" required>
    <input type="email" name="email" placeholder="Correo electrónico" required>
    <textarea name="mensaje" placeholder="Escribe tu mensaje" rows="5" required></textarea>
    <button type="submit">Enviar</button>
  </form>
</body>
</html>
