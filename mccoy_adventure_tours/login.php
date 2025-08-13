<?php
session_start();
$usuario_valido = "admin";
$clave_valida = "1234";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $usuario = $_POST["usuario"];
  $clave = $_POST["clave"];
  if ($usuario === $usuario_valido && $clave === $clave_valida) {
    $_SESSION["usuario"] = $usuario;
    header("Location: admin.php");
    exit();
  } else {
    echo "Usuario o contraseña incorrectos.";
  }
}
?>
