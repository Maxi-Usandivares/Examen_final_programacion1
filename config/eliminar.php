<?php
require_once "../config/conexion.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM entregas WHERE id = $id";
    mysqli_query($conexion, $sql);
}

header("Location: ../views/index.php");
exit;
?>
