<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mascotas Encontradas | PawMatch</title>

<link rel="stylesheet" href="css/dashboard.css">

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

<ul>

<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>

<li><a href="perdidas.php"><i class="fa-solid fa-triangle-exclamation"></i> Perdidas</a></li>

<li><a href="encontradas.php" class="activo"><i class="fa-solid fa-location-dot"></i> Encontradas</a></li>

<li><a href="adopciones.php"><i class="fa-solid fa-heart"></i> Adopciones</a></li>

<li><a href="compatibilidad.php"><i class="fa-solid fa-handshake"></i> Compatibilidad</a></li>

<li><a href="historia.php"><i class="fa-solid fa-clock-rotate-left"></i> Historial</a></li>

<li><a href="perfil.php"><i class="fa-solid fa-user"></i> Perfil</a></li>

<?php if($_SESSION["tipo_usuario"]=="administrador"){ ?>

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

Mascotas Encontradas

</h1>

<?php if(isset($_GET["mensaje"]) && $_GET["mensaje"]=="encontrada"){ ?>

<div style="background:#d4edda;color:#155724;padding:15px;border-radius:10px;margin-bottom:20px;font-weight:bold;">

✅ La mascota fue marcada como encontrada correctamente.

</div>

<?php } ?>

<?php if(isset($_GET["mensaje"]) && $_GET["mensaje"]=="reunida"){ ?>

<div style="background:#d1ecf1;color:#0c5460;padding:15px;border-radius:10px;margin-bottom:20px;font-weight:bold;">

🏠 La mascota fue reunida con su familia.

</div>

<?php } ?>

<section class="cards">

<div class="card">

<i class="fa-solid fa-paw"></i>

<h3>Total Encontradas</h3>

<h2>

<?php

$r=$conexion->query("
SELECT COUNT(*) total
FROM mascotas
WHERE estado='Encontrada'
");

echo $r->fetch_assoc()["total"];

?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-triangle-exclamation"></i>

<h3>Reportes Activos</h3>

<h2>

<?php

$r=$conexion->query("
SELECT COUNT(*) total
FROM mascotas
WHERE estado='Perdida'
");

echo $r->fetch_assoc()["total"];

?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-house"></i>

<h3>Reunidas</h3>

<h2>

<?php

$r=$conexion->query("
SELECT COUNT(*) total
FROM mascotas
WHERE estado='Reunida'
");

echo $r->fetch_assoc()["total"];

?>

</h2>

</div>

</section>

<div class="botones">

<?php

if(
$_SESSION["tipo_usuario"]=="administrador" ||
$_SESSION["tipo_usuario"]=="rescatista"
){

?>

<button
class="btn"
onclick="location.href='registrar_encontrada.php'">

Registrar Mascota

</button>

<?php } ?>

<button
class="btn"
onclick="location.reload()">

Actualizar

</button>

</div>

<div class="buscador">

<input
type="text"
placeholder="Buscar mascota encontrada...">

</div>

<section class="tabla">

<table>

<thead>

<tr>

<th>Foto</th>
<th>Nombre</th>
<th>Especie</th>
<th>Raza</th>
<th>Lugar</th>
<th>Fecha</th>
<th>Estado</th>
<th>Acción</th>

</tr>

</thead>

<tbody>
    <tbody>

<?php

$sql = "
SELECT *
FROM mascotas
WHERE estado='Encontrada'
ORDER BY fecha_publicacion DESC
";

$resultado = $conexion->query($sql);

if($resultado->num_rows>0){

while($fila=$resultado->fetch_assoc()){

?>

<tr>

<td>

<?php if(!empty($fila["imagen"])){ ?>

<img
src="img/mascotas/<?php echo htmlspecialchars($fila["imagen"]); ?>"
width="90"
height="90"
style="object-fit:cover;border-radius:10px;">

<?php }else{ ?>

Sin imagen

<?php } ?>

</td>

<td>

<?php echo htmlspecialchars($fila["nombre"]); ?>

</td>

<td>

<?php echo htmlspecialchars($fila["especie"]); ?>

</td>

<td>

<?php echo htmlspecialchars($fila["raza"]); ?>

</td>

<td>

<?php echo htmlspecialchars($fila["ubicacion"]); ?>

</td>

<td>

<?php echo htmlspecialchars($fila["fecha_publicacion"]); ?>

</td>

<td>

<span class="estado">

<?php echo htmlspecialchars($fila["estado"]); ?>

</span>

</td>

<td>

<?php

if(
$_SESSION["tipo_usuario"]=="administrador" ||
$_SESSION["tipo_usuario"]=="rescatista"
){

?>

<div style="display:flex;gap:8px;flex-wrap:wrap;">

<a
href="editar_encontrada.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn">

✏️ Editar

</a>

<a
href="marcar_reunida.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn"
onclick="return confirm('¿Marcar esta mascota como reunida con su familia?');">

🏠 Reunida

</a>

</div>

<?php

}else{

?>

<button class="btn">

📞 Contactar

</button>

<?php

}

?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="8" style="text-align:center;padding:30px;">

No hay mascotas encontradas registradas.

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