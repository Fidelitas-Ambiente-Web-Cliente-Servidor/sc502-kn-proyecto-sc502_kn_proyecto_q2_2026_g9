<?php

include("config/verificar_sesion.php");
include("config/conexion.php");


/* ==========================================
   VERIFICAR PERMISOS
========================================== */

if(
    $_SESSION["tipo_usuario"] != "administrador" &&
    $_SESSION["tipo_usuario"] != "rescatista"
){

    header("Location: encontradas.php");
    exit();

}


/* ==========================================
   VERIFICAR ID
========================================== */

if(!isset($_GET["id"])){

    header("Location: encontradas.php");
    exit();

}

$id = intval($_GET["id"]);


/* ==========================================
   VERIFICAR QUE LA MASCOTA EXISTA
========================================== */

$stmt = $conexion->prepare("
    SELECT id_mascota
    FROM mascotas
    WHERE id_mascota=?
    AND estado='Encontrada'
");

$stmt->bind_param("i", $id);

$stmt->execute();

$resultado = $stmt->get_result();


if($resultado->num_rows == 0){

    header("Location: encontradas.php");
    exit();

}


/* ==========================================
   CAMBIAR ESTADO
========================================== */

$stmt = $conexion->prepare("
    UPDATE mascotas
    SET estado='Reunida'
    WHERE id_mascota=?
");

$stmt->bind_param("i", $id);


if($stmt->execute()){

    header("Location: encontradas.php?mensaje=reunida");
    exit();

}else{

    echo "Error al actualizar la mascota: "
         . $conexion->error;

}

?>