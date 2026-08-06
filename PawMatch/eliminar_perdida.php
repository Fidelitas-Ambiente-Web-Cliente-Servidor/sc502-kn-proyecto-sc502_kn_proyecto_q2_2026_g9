<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if(!isset($_GET["id"])){

    header("Location: perdidas.php");
    exit();

}

$id = intval($_GET["id"]);

// Buscar la mascota

$stmt = $conexion->prepare("
SELECT
id_usuario,
imagen
FROM mascotas
WHERE id_mascota=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows==0){

    header("Location: perdidas.php");
    exit();

}

$mascota = $resultado->fetch_assoc();

// Verificar permisos

if(

    $mascota["id_usuario"] != $_SESSION["id_usuario"] &&

    $_SESSION["tipo_usuario"] != "administrador" &&

    $_SESSION["tipo_usuario"] != "rescatista"

){

    header("Location: perdidas.php");
    exit();

}

// Eliminar imagen

if(!empty($mascota["imagen"])){

    $ruta = "img/mascotas/".$mascota["imagen"];

    if(file_exists($ruta)){

        unlink($ruta);

    }

}

// Eliminar registro

$stmt = $conexion->prepare("
DELETE
FROM mascotas
WHERE id_mascota=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: perdidas.php?mensaje=eliminado");
exit();

?>