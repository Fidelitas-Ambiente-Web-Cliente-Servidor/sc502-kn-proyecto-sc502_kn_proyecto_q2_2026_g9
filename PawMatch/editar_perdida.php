<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if(!isset($_GET["id"])){

    header("Location: perdidas.php");
    exit();

}

$id = intval($_GET["id"]);
$id_usuario = $_SESSION["id_usuario"];

$stmt = $conexion->prepare("
SELECT *
FROM mascotas
WHERE id_mascota=?
AND id_usuario=?
");

$stmt->bind_param("ii",$id,$id_usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows==0){

    header("Location: perdidas.php");
    exit();

}

$mascota = $resultado->fetch_assoc();

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre = $_POST["nombre"];
    $raza = $_POST["raza"];
    $edad = $_POST["edad"];
    $ubicacion = $_POST["ubicacion"];
    $descripcion = $_POST["descripcion"];

    $stmt = $conexion->prepare("
    UPDATE mascotas
    SET
    nombre=?,
    raza=?,
    edad=?,
    ubicacion=?,
    descripcion=?
    WHERE id_mascota=?
    AND id_usuario=?
    ");

    $stmt->bind_param(
        "sssssii",
        $nombre,
        $raza,
        $edad,
        $ubicacion,
        $descripcion,
        $id,
        $id_usuario
    );

    $stmt->execute();

    header("Location: perdidas.php");
    exit();

}
?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Editar Reporte | PawMatch</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet" href="css/perdidas.css">

</head>

<body>

<header>

<nav class="navbar">

<div class="logo">

🐾 PawMatch

</div>

<ul class="menu">

<li><a href="dashboard.php">Inicio</a></li>

<li><a class="activo" href="perdidas.php">Perdidas</a></li>

<li><a href="encontradas.php">Encontradas</a></li>

<li><a href="adopciones.php">Adopciones</a></li>

<li><a href="perfil.php">Perfil</a></li>

<li><a href="logout.php">Cerrar sesión</a></li>

</ul>

</nav>

</header>

<main>

<section class="formulario-perdida">

<h2>

Editar reporte

</h2>

<form method="POST">

<label>

Nombre

</label>

<input
type="text"
name="nombre"
value="<?php echo htmlspecialchars($mascota["nombre"]); ?>"
required>

<label>

Raza

</label>

<input
type="text"
name="raza"
value="<?php echo htmlspecialchars($mascota["raza"]); ?>">

<label>

Edad

</label>

<input
type="text"
name="edad"
value="<?php echo htmlspecialchars($mascota["edad"]); ?>">

<label>

Ubicación

</label>

<input
type="text"
name="ubicacion"
value="<?php echo htmlspecialchars($mascota["ubicacion"]); ?>"
required>

<label>

Descripción

</label>

<textarea
name="descripcion"
rows="5"><?php echo htmlspecialchars($mascota["descripcion"]); ?></textarea>

<button type="submit">

Guardar cambios

</button>

<a
href="perdidas.php"
class="btn"
style="display:inline-block;margin-top:15px;text-decoration:none;">

Cancelar

</a>

</form>

</section>

</main>

<footer>

<p>

© 2026 PawMatch | Plataforma de rescate y adopción animal

</p>

</footer>

</body>

</html>