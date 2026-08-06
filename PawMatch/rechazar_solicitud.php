<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if($_SESSION["tipo_usuario"]!="administrador"){

    header("Location: admin.php");
    exit();

}

$id_solicitud = intval($_POST["id_solicitud"]);

$stmt = $conexion->prepare("
UPDATE solicitudes
SET estado='Rechazada'
WHERE id_solicitud=?
");

$stmt->bind_param("i",$id_solicitud);
$stmt->execute();

header("Location: admin.php");
exit();

?>