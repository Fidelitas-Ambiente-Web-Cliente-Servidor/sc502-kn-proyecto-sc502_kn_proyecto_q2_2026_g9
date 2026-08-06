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
estado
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

// Verificar si ya estaba encontrada

if($mascota["estado"]=="Encontrada"){

    header("Location: encontradas.php?mensaje=ya");
    exit();

}

// Cambiar estado

$stmt = $conexion->prepare("
UPDATE mascotas
SET estado='Encontrada'
WHERE id_mascota=?
");

$stmt->bind_param("i",$id);

if($stmt->execute()){

    header("Location: encontradas.php?mensaje=encontrada");

}else{

    header("Location: perdidas.php?mensaje=error");

}

exit();

?>