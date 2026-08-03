<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

$id_usuario = $_SESSION["id_usuario"];
$tipo = $_SESSION["tipo_usuario"];

/*-------------------------
TOTAL MASCOTAS
-------------------------*/

if($tipo=="administrador"){

$r=$conexion->query("
SELECT COUNT(*) total
FROM mascotas
");

$totalMascotas=$r->fetch_assoc()["total"];

}else{

$stmt=$conexion->prepare("
SELECT COUNT(*) total
FROM mascotas
WHERE id_usuario=?
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$totalMascotas=$stmt->get_result()->fetch_assoc()["total"];

}

/*-------------------------
TOTAL ADOPCIONES
-------------------------*/

if($tipo=="administrador"){

$r=$conexion->query("
SELECT COUNT(*) total
FROM solicitudes
");

$totalAdopciones=$r->fetch_assoc()["total"];

}else{

$stmt=$conexion->prepare("
SELECT COUNT(*) total
FROM solicitudes
WHERE id_usuario=?
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$totalAdopciones=$stmt->get_result()->fetch_assoc()["total"];

}

/*-------------------------
REPORTES
-------------------------*/

if($tipo=="administrador"){

$r=$conexion->query("
SELECT COUNT(*) total
FROM mascotas
WHERE estado='Perdida'
");

$totalReportes=$r->fetch_assoc()["total"];

}else{

$stmt=$conexion->prepare("
SELECT COUNT(*) total
FROM mascotas
WHERE estado='Perdida'
AND id_usuario=?
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$totalReportes=$stmt->get_result()->fetch_assoc()["total"];

}

/*-------------------------
USUARIOS
-------------------------*/

$r=$conexion->query("
SELECT COUNT(*) total
FROM usuarios
");

$totalUsuarios=$r->fetch_assoc()["total"];

?>
<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>Dashboard | PawMatch</title>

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

<a class="activo"
href="dashboard.php">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

</li>

<?php if($tipo=="administrador"){ ?>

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

<?php } ?>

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

Cerrar Sesión

</a>

</li>

</ul>

</aside>

<main class="main">

<h1>

Bienvenido,

<?php echo $_SESSION["nombre"]; ?>

</h1>

<p>

Tipo de usuario:

<strong>

<?php echo ucfirst($tipo); ?>

</strong>

</p>
<!-- TARJETAS -->

<section class="cards">

    <div class="card">

        <i class="fa-solid fa-dog"></i>

        <h3>Mascotas Registradas</h3>

        <h2><?php echo $totalMascotas; ?></h2>

    </div>

    <div class="card">

        <i class="fa-solid fa-heart"></i>

        <h3>Adopciones</h3>

        <h2><?php echo $totalAdopciones; ?></h2>

    </div>

    <div class="card">

        <i class="fa-solid fa-location-dot"></i>

        <h3>Reportes</h3>

        <h2><?php echo $totalReportes; ?></h2>

    </div>

   <?php if($tipo=="administrador"){ ?>

<div class="card">

    <i class="fa-solid fa-users"></i>

    <h3>Usuarios</h3>

    <h2><?php echo $totalUsuarios; ?></h2>

</div>

<?php } ?>

</section>

<!-- BOTONES -->

<div class="botones">

<?php if($tipo=="administrador"){ ?>

<button
class="btn"
onclick="location.href='perdidas.php'">

Mascotas Perdidas

</button>

<button
class="btn"
onclick="location.href='encontradas.php'">

Mascotas Encontradas

</button>

<button
class="btn"
onclick="location.href='admin.php'">

Administración

</button>

<?php } ?>

<button
class="btn"
onclick="location.href='adopciones.php'">

Adopciones

</button>

<button
class="btn"
onclick="location.href='compatibilidad.php'">

Compatibilidad

</button>

<button
class="btn"
onclick="location.href='perfil.php'">

Mi Perfil

</button>

</div>

<!-- BUSCADOR -->

<div class="buscador">

<input
type="text"
id="buscarMascota"
placeholder="Buscar mascota por nombre...">

</div>

<!-- TABLA -->

<section class="tabla">

<table>

<thead>

<tr>

<th>Foto</th>
<th>Nombre</th>
<th>Especie</th>
<th>Raza</th>
<th>Edad</th>
<th>Estado</th>

</tr>

</thead>

<tbody>

<?php

if($tipo=="administrador"){

$sql="
SELECT *
FROM mascotas
ORDER BY fecha_publicacion DESC";

$stmt=$conexion->prepare($sql);

}else{

$sql="
SELECT *
FROM mascotas
WHERE id_usuario=?
ORDER BY fecha_publicacion DESC";

$stmt=$conexion->prepare($sql);
$stmt->bind_param("i",$id_usuario);

}

$stmt->execute();

$resultado=$stmt->get_result();

if($resultado->num_rows>0){

while($m=$resultado->fetch_assoc()){

?>

<tr>

<td>

<?php

if(!empty($m["imagen"])){

?>

<img
src="img/mascotas/<?php echo $m["imagen"]; ?>"
width="70"
height="70"
style="border-radius:10px;object-fit:cover;">

<?php

}else{

echo "Sin foto";

}

?>

</td>

<td><?php echo $m["nombre"]; ?></td>

<td><?php echo $m["especie"]; ?></td>

<td><?php echo $m["raza"]; ?></td>

<td><?php echo $m["edad"]; ?></td>

<td>

<?php echo $m["estado"]; ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6">

No hay mascotas registradas.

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

<script>

const buscador = document.getElementById("buscarMascota");

if(buscador){

buscador.addEventListener("keyup",function(){

let texto=this.value.toLowerCase();

let filas=document.querySelectorAll("tbody tr");

filas.forEach(function(fila){

let contenido=fila.innerText.toLowerCase();

if(contenido.indexOf(texto)>-1){

fila.style.display="";

}else{

fila.style.display="none";

}

});

});

}

</script>

</body>

</html>