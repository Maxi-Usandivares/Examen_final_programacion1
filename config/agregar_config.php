<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombreCliente'];
    $direccion = $_POST['direccion'];
    $codigo = $_POST['codigoPostal'];
    $estado = $_POST['estadoEnvio'];
    $fecha = $_POST['fechaEnvio'];

    $sql = "INSERT INTO entregas (nombreCliente, direccion, codigoPostal, estadoEnvio, fechaEnvio)
            VALUES ('$nombre', '$direccion', '$codigo', '$estado', '$fecha')";

    mysqli_query($conexion, $sql);
    header("Location: ../views/index.php");
    exit;
}
?>