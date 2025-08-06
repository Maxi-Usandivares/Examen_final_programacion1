<?php
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'envios';

    $conexion = new mysqli($host, $username, $password, $dbname);
    
    if ($conexion->connect_error) {
        die("Conexión fallida: " . $conexion->connect_error);
    }
?>