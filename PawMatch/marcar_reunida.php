<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if(
    $_SESSION["tipo_usuario"]!="administrador" &&
    $_SESSION["tipo_usuario"]!="rescatista"
){
    header("Location: encontradas.php");
    exit();
}

if(!isset($_GET["id"])){

    header("Location: encontradas.php");
    exit();

}

$id = intval($_GET["id"]);

$stmt = $conexion->prepare("
UPDATE mascotas
SET estado='Reunida'
WHERE id_mascota=?
");

$stmt->bind_param("i",$id);

$stmt->execute();

header("Location: encontradas.php?mensaje=reunida");
exit();

?>