<?php

$host = "db";               // Nombre del servicio MySQL en Docker
$usuario = "root";
$contrasena = "root";
$basedatos = "PawMatch_db";

// Crear conexión
$conexion = new mysqli($host, $usuario, $contrasena, $basedatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Configurar codificación UTF-8
$conexion->set_charset("utf8");

?>