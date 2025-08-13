<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST["nombre"]);
    $email = htmlspecialchars($_POST["email"]);
    $tour = htmlspecialchars($_POST["tour"]);
    $fecha = htmlspecialchars($_POST["fecha"]);
    $comentarios = htmlspecialchars($_POST["comentarios"]);

    $mensaje = "Reserva recibida:\n";
    $mensaje .= "Nombre: $nombre\n";
    $mensaje .= "Email: $email\n";
    $mensaje .= "Tour: $tour\n";
    $mensaje .= "Fecha: $fecha\n";
    $mensaje .= "Comentarios: $comentarios\n";

    echo nl2br($mensaje);
} else {
    echo "Acceso no permitido.";
}
?>
