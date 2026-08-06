<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if($_SESSION["tipo_usuario"]!="adoptante"){

    header("Location: adopciones.php");
    exit();

}

if(!isset($_POST["id_mascota"])){

    header("Location: adopciones.php");
    exit();

}

$id_mascota = $_POST["id_mascota"];
$id_usuario = $_SESSION["id_usuario"];

/*==============================
VERIFICAR SOLICITUD PENDIENTE
==============================*/

$sql="SELECT id_solicitud
FROM solicitudes
WHERE id_usuario=?
AND id_mascota=?
AND estado='Pendiente'";

$stmt=$conexion->prepare($sql);

$stmt->bind_param(
"ii",
$id_usuario,
$id_mascota
);

$stmt->execute();

if($stmt->get_result()->num_rows>0){

    header("Location: adopciones.php?mensaje=existe");
    exit();

}

/*==============================
VERIFICAR SI EXISTE RECHAZADA
==============================*/

$sql="SELECT id_solicitud
FROM solicitudes
WHERE id_usuario=?
AND id_mascota=?
AND estado='Rechazada'
ORDER BY id_solicitud DESC
LIMIT 1";

$stmt=$conexion->prepare($sql);

$stmt->bind_param(
"ii",
$id_usuario,
$id_mascota
);

$stmt->execute();

$resultado=$stmt->get_result();

if($resultado->num_rows>0){

    $fila=$resultado->fetch_assoc();

    $sql="UPDATE solicitudes
    SET estado='Pendiente',
        fecha=NOW()
    WHERE id_solicitud=?";

    $stmt=$conexion->prepare($sql);

    $stmt->bind_param(
    "i",
    $fila["id_solicitud"]
    );

    $stmt->execute();

    header("Location: adopciones.php?mensaje=enviada");
    exit();

}

/*==============================
CREAR NUEVA SOLICITUD
==============================*/

$sql="INSERT INTO solicitudes
(
id_usuario,
id_mascota,
estado
)
VALUES
(
?,?,
'Pendiente'
)";

$stmt=$conexion->prepare($sql);

$stmt->bind_param(
"ii",
$id_usuario,
$id_mascota
);

if($stmt->execute()){

    header("Location: adopciones.php?mensaje=enviada");

}else{

    header("Location: adopciones.php?mensaje=error");

}

exit();

?>