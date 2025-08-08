<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $mensaje = $_POST["mensaje"];

    $stmt = $conn->prepare("INSERT INTO mensajes_contacto (nombre, email, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $mensaje);

    if ($stmt->execute()) {
        echo "<h3>Gracias, $nombre. Hemos recibido tu mensaje.</h3>";
    } else {
        echo "<h3>Error al enviar el mensaje.</h3>";
    }

    $stmt->close();
    $conn->close();
}
?>