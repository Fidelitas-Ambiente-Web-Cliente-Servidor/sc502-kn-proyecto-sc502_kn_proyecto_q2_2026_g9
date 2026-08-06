<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if($_SESSION["tipo_usuario"]!="administrador"){

    header("Location: dashboard.php");
    exit();

}

/*==============================
ESTADÍSTICAS
==============================*/

$r = $conexion->query("SELECT COUNT(*) total FROM usuarios");
$totalUsuarios = $r->fetch_assoc()["total"];

$r = $conexion->query("SELECT COUNT(*) total FROM mascotas");
$totalMascotas = $r->fetch_assoc()["total"];

$r = $conexion->query("SELECT COUNT(*) total
FROM mascotas
WHERE estado='Perdida'");
$totalReportes = $r->fetch_assoc()["total"];

$r = $conexion->query("SELECT COUNT(*) total
FROM solicitudes");
$totalSolicitudes = $r->fetch_assoc()["total"];

/*==============================
SOLICITUDES
==============================*/

$sql = "
SELECT
s.id_solicitud,
s.estado,
s.fecha,
m.id_mascota,
m.nombre AS mascota,
u.nombre AS usuario
FROM solicitudes s
INNER JOIN mascotas m
ON s.id_mascota=m.id_mascota
INNER JOIN usuarios u
ON s.id_usuario=u.id_usuario
ORDER BY s.fecha DESC
";

$solicitudes = $conexion->query($sql);

?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>Panel Administrativo | PawMatch</title>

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

<?php echo ucfirst($_SESSION["tipo_usuario"]); ?>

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

<a href="historia.php">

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

<li>

<a class="activo"
href="admin.php">

<i class="fa-solid fa-user-shield"></i>

Administración

</a>

</li>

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

Panel Administrativo

</h1>

<section class="cards">

<div class="card">

<i class="fa-solid fa-users"></i>

<h3>Usuarios</h3>

<h2>

<?php echo $totalUsuarios; ?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-dog"></i>

<h3>Mascotas</h3>

<h2>

<?php echo $totalMascotas; ?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-triangle-exclamation"></i>

<h3>Reportes</h3>

<h2>

<?php echo $totalReportes; ?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-heart"></i>

<h3>Solicitudes</h3>

<h2>

<?php echo $totalSolicitudes; ?>

</h2>

</div>

</section>

<h2 style="margin:35px 0 20px;">

Solicitudes de adopción

</h2>

<section class="tabla">

<table>

<thead>

<tr>

<th>ID</th>
<th>Mascota</th>
<th>Solicitante</th>
<th>Fecha</th>
<th>Estado</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>
    <?php

if($solicitudes->num_rows>0){

while($fila=$solicitudes->fetch_assoc()){

?>

<tr>

<td>

<?php echo $fila["id_solicitud"]; ?>

</td>

<td>

<?php echo $fila["mascota"]; ?>

</td>

<td>

<?php echo $fila["usuario"]; ?>

</td>

<td>

<?php echo $fila["fecha"]; ?>

</td>

<td>

<?php

if($fila["estado"]=="Pendiente"){

echo "<span style='color:orange;font-weight:bold;'>Pendiente</span>";

}elseif($fila["estado"]=="Aprobada"){

echo "<span style='color:green;font-weight:bold;'>Aprobada</span>";

}else{

echo "<span style='color:red;font-weight:bold;'>Rechazada</span>";

}

?>

</td>

<td>

<?php if($fila["estado"]=="Pendiente"){ ?>

<form
action="aprobar_solicitud.php"
method="POST"
style="display:inline;">

<input
type="hidden"
name="id_solicitud"
value="<?php echo $fila["id_solicitud"]; ?>">

<input
type="hidden"
name="id_mascota"
value="<?php echo $fila["id_mascota"]; ?>">

<button
class="btn"
type="submit">

Aprobar

</button>

</form>

<form
action="rechazar_solicitud.php"
method="POST"
style="display:inline;">

<input
type="hidden"
name="id_solicitud"
value="<?php echo $fila["id_solicitud"]; ?>">

<button
class="btn"
style="background:#c62828;"
type="submit">

Rechazar

</button>

</form>

<?php }else{ ?>

Sin acciones

<?php } ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6"
style="text-align:center;padding:30px;">

No existen solicitudes de adopción.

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