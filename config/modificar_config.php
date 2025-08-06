<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombreCliente'];
    $direccion = $_POST['direccion'];
    $codigo = $_POST['codigoPostal'];
    $estado = $_POST['estadoEnvio'];
    $fecha = $_POST['fechaEnvio'];
}
?>