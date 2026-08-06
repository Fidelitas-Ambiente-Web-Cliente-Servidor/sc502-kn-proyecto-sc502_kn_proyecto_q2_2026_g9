<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if($_SESSION["tipo_usuario"]!="administrador"){

    header("Location: admin.php");
    exit();

}

$id_solicitud = intval($_POST["id_solicitud"]);
$id_mascota = intval($_POST["id_mascota"]);

/* Aprobar la solicitud */

$stmt = $conexion->prepare("
UPDATE solicitudes
SET estado='Aprobada'
WHERE id_solicitud=?
");

$stmt->bind_param("i",$id_solicitud);
$stmt->execute();

/* Cambiar el estado de la mascota */

$stmt = $conexion->prepare("
UPDATE mascotas
SET estado='Adoptada'
WHERE id_mascota=?
");

$stmt->bind_param("i",$id_mascota);
$stmt->execute();

/* Rechazar las demás solicitudes de la misma mascota */

$stmt = $conexion->prepare("
UPDATE solicitudes
SET estado='Rechazada'
WHERE id_mascota=?
AND id_solicitud<>?
");

$stmt->bind_param(
"ii",
$id_mascota,
$id_solicitud
);

$stmt->execute();

header("Location: admin.php");
exit();

?>