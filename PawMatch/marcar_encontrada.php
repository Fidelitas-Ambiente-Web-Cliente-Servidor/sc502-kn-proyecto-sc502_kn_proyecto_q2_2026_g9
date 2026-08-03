<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if(!isset($_GET["id"])){

    header("Location: perdidas.php");
    exit();

}

$id = intval($_GET["id"]);
$id_usuario = $_SESSION["id_usuario"];

$stmt = $conexion->prepare("
UPDATE mascotas
SET estado='Encontrada'
WHERE id_mascota=?
AND id_usuario=?
");

$stmt->bind_param("ii",$id,$id_usuario);

$stmt->execute();

header("Location: encontradas.php");

exit();

?>