<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if(!isset($_GET["id"])){

    header("Location: perdidas.php");
    exit();

}

$id = intval($_GET["id"]);
$id_usuario = $_SESSION["id_usuario"];

// Obtener imagen

$stmt = $conexion->prepare("
SELECT imagen
FROM mascotas
WHERE id_mascota=?
AND id_usuario=?
");

$stmt->bind_param("ii",$id,$id_usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows==0){

    header("Location: perdidas.php");
    exit();

}

$mascota = $resultado->fetch_assoc();

if($mascota["imagen"]!=""){

    $ruta="img/mascotas/".$mascota["imagen"];

    if(file_exists($ruta)){

        unlink($ruta);

    }

}

$stmt = $conexion->prepare("
DELETE
FROM mascotas
WHERE id_mascota=?
AND id_usuario=?
");

$stmt->bind_param("ii",$id,$id_usuario);
$stmt->execute();

header("Location: perdidas.php");

exit();

?>