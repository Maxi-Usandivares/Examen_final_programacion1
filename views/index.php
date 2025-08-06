<?php
    require_once "../config/conexion.php";

$sql = "SELECT * FROM entregas ORDER BY id";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>vista de envios</title>
</head>
<body>
    <h1>Gestion de envios</h1>
    <a href="agregar.php">agregar</a>
    <br><br>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre del cliente</th>
            <th>Direccion</th>
            <th>Codigo Postal</th>
            <th>Estado de envio</th>
            <th>Fecha de envio</th>
            <th>Modificar</th>
        </tr>
    <?php while ($envio = mysqli_fetch_assoc($resultado)) : ?>
            <tr>
                <td><?= $envio['id'] ?></td>
                <td><?= $envio['nombreCliente']?> </td>
                <td><?= $envio['direccion']?></td>
                <td><?= $envio['codigoPostal'] ?></td>
                <td><?= $envio['estadoEnvio'] ?></td>
                <td><?= $envio['fechaEnvio']?></td>
                <td>
                    <a href="../config/eliminar.php?id=<?= $envio['id'] ?>"onclick="return confirm('Realmente desea eliminar este este envio?')">Eliminar</a>
                    <a href="modificar.php?id=<?= $envio['id'] ?>">Modificar</a>
                </td>
            </tr>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
