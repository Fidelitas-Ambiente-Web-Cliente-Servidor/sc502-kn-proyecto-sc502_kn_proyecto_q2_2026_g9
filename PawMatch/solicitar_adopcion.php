<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if ($_SESSION["tipo_usuario"] != "adoptante") {

    header("Location: adopciones.php");
    exit();

}

if (isset($_POST["id_mascota"])) {

    $id_mascota = $_POST["id_mascota"];
    $id_usuario = $_SESSION["id_usuario"];

    // Verificar que no exista una solicitud pendiente
    $sql = "SELECT * FROM solicitudes
            WHERE id_usuario=? AND id_mascota=? AND estado='Pendiente'";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ii", $id_usuario, $id_mascota);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 0) {

        $sql = "INSERT INTO solicitudes
                (id_usuario,id_mascota,estado)
                VALUES (?,?,'Pendiente')";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ii", $id_usuario, $id_mascota);
        $stmt->execute();
    }

}

header("Location: adopciones.php");
exit();

?>