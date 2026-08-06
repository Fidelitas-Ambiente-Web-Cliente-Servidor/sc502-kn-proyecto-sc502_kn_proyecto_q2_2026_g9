<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

$id_usuario = $_SESSION["id_usuario"];

/*=========================
  DATOS DEL USUARIO
=========================*/

$stmt = $conexion->prepare("
SELECT *
FROM usuarios
WHERE id_usuario=?
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$usuario = $stmt->get_result()->fetch_assoc();

$mensaje = "";

/*=========================
  ESTADÍSTICAS
=========================*/

// Mascotas registradas

$stmt = $conexion->prepare("
SELECT COUNT(*) total
FROM mascotas
WHERE id_usuario=?
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$totalMascotas = $stmt->get_result()->fetch_assoc()["total"];

// Mascotas perdidas

$stmt = $conexion->prepare("
SELECT COUNT(*) total
FROM mascotas
WHERE id_usuario=?
AND estado='Perdida'
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$totalPerdidas = $stmt->get_result()->fetch_assoc()["total"];

// Solicitudes

$stmt = $conexion->prepare("
SELECT COUNT(*) total
FROM solicitudes
WHERE id_usuario=?
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$totalSolicitudes = $stmt->get_result()->fetch_assoc()["total"];

// Adopciones aprobadas

$stmt = $conexion->prepare("
SELECT COUNT(*) total
FROM solicitudes
WHERE id_usuario=?
AND estado='Aprobada'
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$totalAdoptadas = $stmt->get_result()->fetch_assoc()["total"];

/*=========================
  ACTUALIZAR PERFIL
=========================*/

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre=$_POST["nombre"];
    $telefono=$_POST["telefono"];
    $ubicacion=$_POST["ubicacion"];

    $foto=$usuario["foto"];

    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"]==0){

        $carpeta="img/usuarios/";

        if(!is_dir($carpeta)){
            mkdir($carpeta,0777,true);
        }

        $extension=strtolower(pathinfo($_FILES["foto"]["name"],PATHINFO_EXTENSION));

        $foto=time()."_".uniqid().".".$extension;

        move_uploaded_file(
            $_FILES["foto"]["tmp_name"],
            $carpeta.$foto
        );

    }

    $stmt=$conexion->prepare("
    UPDATE usuarios
    SET
    nombre=?,
    telefono=?,
    ubicacion=?,
    foto=?
    WHERE id_usuario=?
    ");

    $stmt->bind_param(
        "ssssi",
        $nombre,
        $telefono,
        $ubicacion,
        $foto,
        $id_usuario
    );

    if($stmt->execute()){

        $_SESSION["nombre"]=$nombre;
        $_SESSION["foto"]=$foto;

        header("Location: perfil.php");
        exit();

    }

}
?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>PawMatch | Perfil</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/perfil.css">

</head>

<body>

<header>

<nav class="navbar">

<div class="logo">

🐾 PawMatch

</div>

<ul class="menu">

<li>

<a href="dashboard.php">

Inicio

</a>

</li>

<li>

<a href="perdidas.php">

Perdidas

</a>

</li>

<li>

<a href="encontradas.php">

Encontradas

</a>

</li>

<li>

<a href="adopciones.php">

Adopciones

</a>

</li>

<li>

<a href="compatibilidad.php">

Compatibilidad

</a>

</li>

<li>

<a class="activo" href="perfil.php">

Perfil

</a>

</li>

<li>

<a href="logout.php">

Cerrar sesión

</a>

</li>

</ul>

</nav>

</header>

<main>

<section class="perfil-cards">

<div class="card">

<h3>❤️ Adoptadas</h3>

<h2>

<?php echo $totalAdoptadas; ?>

</h2>

</div>

<div class="card">

<h3>🚨 Perdidas</h3>

<h2>

<?php echo $totalPerdidas; ?>

</h2>

</div>

<div class="card">

<h3>📋 Solicitudes</h3>

<h2>

<?php echo $totalSolicitudes; ?>

</h2>

</div>

<div class="card">

<h3>🐾 Registradas</h3>

<h2>

<?php echo $totalMascotas; ?>

</h2>

</div>

</section>

<section class="perfil-header">

<div class="foto-perfil">

<img
src="img/usuarios/<?php echo !empty($usuario["foto"]) ? $usuario["foto"] : "perfil.png"; ?>"
alt="Foto de perfil">

</div>

<div class="datos-principales">

<h1>

<?php echo htmlspecialchars($usuario["nombre"]); ?>

</h1>

<p>

👤 <?php echo ucfirst($usuario["tipo_usuario"]); ?>

</p>

<p>

📧 <?php echo htmlspecialchars($usuario["correo"]); ?>

</p>

<p>

📍 <?php echo htmlspecialchars($usuario["ubicacion"]); ?>

</p>

</div>

</section>
<section class="informacion">

<h2>

Información personal

</h2>

<form
id="formPerfil"
method="POST"
enctype="multipart/form-data">

<label>

Foto de perfil

</label>

<input
type="file"
name="foto"
accept="image/*">

<label>

Nombre completo

</label>

<input
type="text"
name="nombre"
value="<?php echo htmlspecialchars($usuario["nombre"]); ?>"
required>

<label>

Correo electrónico

</label>

<input
type="email"
value="<?php echo htmlspecialchars($usuario["correo"]); ?>"
disabled>

<label>

Teléfono

</label>

<input
type="text"
name="telefono"
value="<?php echo htmlspecialchars($usuario["telefono"]); ?>">

<label>

Ubicación

</label>

<input
type="text"
name="ubicacion"
value="<?php echo htmlspecialchars($usuario["ubicacion"]); ?>">

<label>

Tipo de usuario

</label>

<input
type="text"
value="<?php echo ucfirst(htmlspecialchars($usuario["tipo_usuario"])); ?>"
disabled>

<button type="submit">

Guardar cambios

</button>

</form>

</section>

<section class="mis-mascotas">

<h2>

❤️ Mis mascotas adoptadas

</h2>

<div class="contenedor-tarjetas">

<?php

$stmt=$conexion->prepare("
SELECT m.*
FROM solicitudes s
INNER JOIN mascotas m
ON s.id_mascota=m.id_mascota
WHERE s.id_usuario=?
AND s.estado='Aprobada'
ORDER BY s.fecha DESC
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$resultado=$stmt->get_result();

if($resultado->num_rows>0){

while($m=$resultado->fetch_assoc()){

?>

<div class="card">

<?php if(!empty($m["imagen"])){ ?>

<img
src="img/mascotas/<?php echo htmlspecialchars($m["imagen"]); ?>"
alt="<?php echo htmlspecialchars($m["nombre"]); ?>">

<?php }else{ ?>

<img
src="img/mascotas/default.jpg"
alt="Mascota">

<?php } ?>

<h3>

<?php echo htmlspecialchars($m["nombre"]); ?>

</h3>

<p>

🐾 <?php echo htmlspecialchars($m["especie"]); ?>

</p>

<p>

<?php echo htmlspecialchars($m["raza"]); ?>

</p>

<p>

<strong class="estado-adoptada">

Adoptada

</strong>

</p>

</div>

<?php

}

}else{

echo "<p>No tienes mascotas adoptadas.</p>";

}

?>

</div>

</section>
<section class="mis-mascotas">

<h2>

🚨 Mis mascotas perdidas

</h2>

<div class="contenedor-tarjetas">

<?php

$stmt=$conexion->prepare("
SELECT *
FROM mascotas
WHERE id_usuario=?
AND estado='Perdida'
ORDER BY fecha_publicacion DESC
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$resultado=$stmt->get_result();

if($resultado->num_rows>0){

while($m=$resultado->fetch_assoc()){

?>

<div class="card">

<?php if(!empty($m["imagen"])){ ?>

<img
src="img/mascotas/<?php echo htmlspecialchars($m["imagen"]); ?>"
alt="<?php echo htmlspecialchars($m["nombre"]); ?>">

<?php }else{ ?>

<img
src="img/mascotas/default.jpg"
alt="Mascota">

<?php } ?>

<h3>

<?php echo htmlspecialchars($m["nombre"]); ?>

</h3>

<p>

🐾 <?php echo htmlspecialchars($m["especie"]); ?>

</p>

<p>

<?php echo htmlspecialchars($m["raza"]); ?>

</p>

<p>

<strong class="estado-perdida">

Perdida

</strong>

</p>

</div>

<?php

}

}else{

?>

<p>

No tienes mascotas perdidas.

</p>

<?php

}

?>

</div>

</section>

<section class="actividad">

<h2>

📋 Mis solicitudes de adopción

</h2>

<ul>

<?php

$stmt=$conexion->prepare("
SELECT
m.nombre,
s.estado
FROM solicitudes s
INNER JOIN mascotas m
ON s.id_mascota=m.id_mascota
WHERE s.id_usuario=?
ORDER BY s.fecha DESC
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$resultado=$stmt->get_result();

if($resultado->num_rows>0){

while($s=$resultado->fetch_assoc()){

?>

<li>

<strong>

<?php echo htmlspecialchars($s["nombre"]); ?>

</strong>

-

<?php

switch($s["estado"]){

case "Pendiente":
echo "<span class='estado-pendiente'>🟡 Pendiente</span>";
break;

case "Aprobada":
echo "<span class='estado-adoptada'>🟢 Aprobada</span>";
break;

case "Rechazada":
echo "<span class='estado-perdida'>🔴 Rechazada</span>";
break;

default:
echo htmlspecialchars($s["estado"]);

}

?>

</li>

<?php

}

}else{

?>

<li>

No has realizado solicitudes.

</li>

<?php

}

?>

</ul>

</section>
<section class="mis-mascotas">

<h2>

🐾 Mis mascotas registradas

</h2>

<div class="contenedor-tarjetas">

<?php

$stmt=$conexion->prepare("
SELECT *
FROM mascotas
WHERE id_usuario=?
ORDER BY fecha_publicacion DESC
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$resultado=$stmt->get_result();

if($resultado->num_rows>0){

while($m=$resultado->fetch_assoc()){

?>

<div class="card">

<?php if(!empty($m["imagen"])){ ?>

<img
src="img/mascotas/<?php echo htmlspecialchars($m["imagen"]); ?>"
alt="<?php echo htmlspecialchars($m["nombre"]); ?>">

<?php }else{ ?>

<img
src="img/mascotas/default.jpg"
alt="Mascota">

<?php } ?>

<h3>

<?php echo htmlspecialchars($m["nombre"]); ?>

</h3>

<p>

🐾 <?php echo htmlspecialchars($m["especie"]); ?>

</p>

<p>

<?php echo htmlspecialchars($m["raza"]); ?>

</p>

<p>

Estado:

<?php

switch($m["estado"]){

case "Disponible":

echo "<strong class='estado-disponible'>Disponible</strong>";

break;

case "Perdida":

echo "<strong class='estado-perdida'>Perdida</strong>";

break;

case "Encontrada":

echo "<strong class='estado-encontrada'>Encontrada</strong>";

break;

case "Adoptada":

echo "<strong class='estado-adoptada'>Adoptada</strong>";

break;

default:

echo "<strong>".htmlspecialchars($m["estado"])."</strong>";

}

?>

</p>

</div>

<?php

}

}else{

?>

<p>

Todavía no has registrado mascotas.

</p>

<?php

}

?>

</div>

</section>

</main>

<footer>

<p>

© 2026 PawMatch | Plataforma de rescate y adopción animal

</p>

</footer>

</body>

</html>