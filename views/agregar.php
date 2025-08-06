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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar envio</title>
</head>
<body>
    <h1>Agregar Envio</h1>
    <form action="../config/agregar_config.php" method="POST">
        <label>Nombre del cliente:</label><br>
        <input type="text" name="nombreCliente" required><br>

        <label>Dirección del cliente:</label><br>
        <input type="text" name="direccion" required><br>

        <label>Código Postal del cliente:</label><br>
        <input type="text" name="codigoPostal" required><br>

        <label>Estado del envio:</label><br>
        <select name="estadoEnvio" required>
            <option value="En tránsito">En transito</option>
            <option value="Pendiente">Pendiente</option>
            <option value="Cancelado">Cancelado</option>
        </select><br>

        <label>Fecha:</label><br>
        <input type="date" name="fechaEnvio" required><br><br>

        <input type="submit" value="Guardar">
        <a href="index.php">Volver</a>
    </form>
</body>
</html>