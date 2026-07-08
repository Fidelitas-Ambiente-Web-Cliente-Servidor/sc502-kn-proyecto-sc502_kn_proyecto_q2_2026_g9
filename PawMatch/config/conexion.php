<?php
$host = "db";          // Nombre del servicio MySQL en Docker
$usuario = "appuser";
$contrasena = "apppass";
$basedatos = "PawMatch_db";

$conexion = new mysqli($host, $usuario, $contrasena, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>