<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

$id_usuario = $_SESSION["id_usuario"];
$tipo = $_SESSION["tipo_usuario"];

/*=================================
TOTAL SOLICITUDES
=================================*/

if($tipo=="administrador"){

    $r=$conexion->query("
    SELECT COUNT(*) total
    FROM solicitudes
    ");

}else{

    $stmt=$conexion->prepare("
    SELECT COUNT(*) total
    FROM solicitudes
    WHERE id_usuario=?
    ");

    $stmt->bind_param("i",$id_usuario);
    $stmt->execute();

    $r=$stmt->get_result();

}

$totalSolicitudes=$r->fetch_assoc()["total"];

/*=================================
PENDIENTES
=================================*/

if($tipo=="administrador"){

    $r=$conexion->query("
    SELECT COUNT(*) total
    FROM solicitudes
    WHERE estado='Pendiente'
    ");

}else{

    $stmt=$conexion->prepare("
    SELECT COUNT(*) total
    FROM solicitudes
    WHERE estado='Pendiente'
    AND id_usuario=?
    ");

    $stmt->bind_param("i",$id_usuario);
    $stmt->execute();

    $r=$stmt->get_result();

}

$totalPendientes=$r->fetch_assoc()["total"];

/*=================================
APROBADAS
=================================*/

if($tipo=="administrador"){

    $r=$conexion->query("
    SELECT COUNT(*) total
    FROM solicitudes
    WHERE estado='Aprobada'
    ");

}else{

    $stmt=$conexion->prepare("
    SELECT COUNT(*) total
    FROM solicitudes
    WHERE estado='Aprobada'
    AND id_usuario=?
    ");

    $stmt->bind_param("i",$id_usuario);
    $stmt->execute();

    $r=$stmt->get_result();

}

$totalAprobadas=$r->fetch_assoc()["total"];

/*=================================
CONSULTA DEL HISTORIAL
=================================*/

if($tipo=="administrador"){

$sql="

SELECT

s.id_solicitud,
s.fecha,
s.estado,

u.nombre AS usuario,

m.nombre AS mascota

FROM solicitudes s

INNER JOIN usuarios u
ON s.id_usuario=u.id_usuario

INNER JOIN mascotas m
ON s.id_mascota=m.id_mascota

ORDER BY s.fecha DESC

";

$stmt=$conexion->prepare($sql);

}else{

$sql="

SELECT

s.id_solicitud,
s.fecha,
s.estado,

u.nombre AS usuario,

m.nombre AS mascota

FROM solicitudes s

INNER JOIN usuarios u
ON s.id_usuario=u.id_usuario

INNER JOIN mascotas m
ON s.id_mascota=m.id_mascota

WHERE s.id_usuario=?

ORDER BY s.fecha DESC

";

$stmt=$conexion->prepare($sql);

$stmt->bind_param("i",$id_usuario);

}

$stmt->execute();

$historial=$stmt->get_result();

?>
<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>

Historial | PawMatch

</title>

<link rel="stylesheet"
href="css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="dashboard">
 <aside class="sidebar">

<h2>

<i class="fa-solid fa-paw"></i>

PawMatch

</h2>

<p style="text-align:center;margin-bottom:25px;">

<strong>

<?php echo $_SESSION["nombre"]; ?>

</strong>

<br>

<?php echo ucfirst($tipo); ?>

</p>

<ul>

<li>

<a href="dashboard.php">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

</li>

<li>

<a href="perdidas.php">

<i class="fa-solid fa-triangle-exclamation"></i>

Perdidas

</a>

</li>

<li>

<a href="encontradas.php">

<i class="fa-solid fa-location-dot"></i>

Encontradas

</a>

</li>

<li>

<a href="adopciones.php">

<i class="fa-solid fa-heart"></i>

Adopciones

</a>

</li>

<li>

<a href="compatibilidad.php">

<i class="fa-solid fa-handshake"></i>

Compatibilidad

</a>

</li>

<li>

<a class="activo" href="historia.php">

<i class="fa-solid fa-clock-rotate-left"></i>

Historial

</a>

</li>

<li>

<a href="perfil.php">

<i class="fa-solid fa-user"></i>

Perfil

</a>

</li>

<?php if($tipo=="administrador"){ ?>

<li>

<a href="admin.php">

<i class="fa-solid fa-user-shield"></i>

Administración

</a>

</li>

<?php } ?>

<li>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Cerrar sesión

</a>

</li>

</ul>

</aside>

<main class="main">

<h1>

Historial de Solicitudes

</h1>

<p style="margin-bottom:25px;">

<?php

if($tipo=="administrador"){

echo "Visualizando todas las solicitudes del sistema.";

}else{

echo "Visualizando únicamente tus solicitudes de adopción.";

}

?>

</p>

<section class="cards">

<div class="card">

<i class="fa-solid fa-file-signature"></i>

<h3>

Solicitudes

</h3>

<h2>

<?php echo $totalSolicitudes; ?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-clock"></i>

<h3>

Pendientes

</h3>

<h2>

<?php echo $totalPendientes; ?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-circle-check"></i>

<h3>

Aprobadas

</h3>

<h2>

<?php echo $totalAprobadas; ?>

</h2>

</div>

</section>

<section class="tabla">

<table>

<thead>

<tr>

<th>Fecha</th>

<th>Mascota</th>

<th>Usuario</th>

<th>Acción</th>

<th>Estado</th>

</tr>

</thead>

<tbody>
 <?php

if($historial->num_rows>0){

while($fila=$historial->fetch_assoc()){

?>

<tr>

<td>

<?php echo date("d/m/Y",strtotime($fila["fecha"])); ?>

</td>

<td>

<?php echo htmlspecialchars($fila["mascota"]); ?>

</td>

<td>

<?php echo htmlspecialchars($fila["usuario"]); ?>

</td>

<td>

Solicitud de adopción

</td>

<td>

<?php

switch($fila["estado"]){

case "Pendiente":

?>

<span style="
background:#fff3cd;
color:#856404;
padding:6px 12px;
border-radius:20px;
font-weight:bold;
">

🟡 Pendiente

</span>

<?php

break;

case "Aprobada":

?>

<span style="
background:#d4edda;
color:#155724;
padding:6px 12px;
border-radius:20px;
font-weight:bold;
">

🟢 Aprobada

</span>

<?php

break;

case "Rechazada":

?>

<span style="
background:#f8d7da;
color:#721c24;
padding:6px 12px;
border-radius:20px;
font-weight:bold;
">

🔴 Rechazada

</span>

<?php

break;

default:

echo $fila["estado"];

break;

}

?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" style="text-align:center;padding:30px;">

No hay solicitudes registradas.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</section>     
</main>

</div>

</body>

</html>