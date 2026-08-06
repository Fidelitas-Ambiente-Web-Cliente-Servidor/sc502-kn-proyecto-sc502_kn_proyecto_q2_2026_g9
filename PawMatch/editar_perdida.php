<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if(!isset($_GET["id"])){

    header("Location: perdidas.php");
    exit();

}

$id = intval($_GET["id"]);

// Buscar la mascota

$stmt = $conexion->prepare("
SELECT *
FROM mascotas
WHERE id_mascota=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows==0){

    header("Location: perdidas.php");
    exit();

}

$mascota = $resultado->fetch_assoc();

// Verificar permisos

if(

    $mascota["id_usuario"] != $_SESSION["id_usuario"] &&
    $_SESSION["tipo_usuario"] != "administrador" &&
    $_SESSION["tipo_usuario"] != "rescatista"

){

    header("Location: perdidas.php");
    exit();

}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre = trim($_POST["nombre"]);
    $raza = trim($_POST["raza"]);
    $edad = trim($_POST["edad"]);
    $ubicacion = trim($_POST["ubicacion"]);
    $descripcion = trim($_POST["descripcion"]);

    $stmt = $conexion->prepare("
    UPDATE mascotas
    SET
        nombre=?,
        raza=?,
        edad=?,
        ubicacion=?,
        descripcion=?
    WHERE id_mascota=?
    ");

    $stmt->bind_param(
        "sssssi",
        $nombre,
        $raza,
        $edad,
        $ubicacion,
        $descripcion,
        $id
    );

    if($stmt->execute()){

        header("Location: perdidas.php?mensaje=editado");
        exit();

    }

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

<li><a href="compatibilidad.php">Compatibilidad</a></li>

<li><a href="perfil.php">Perfil</a></li>

<li><a href="logout.php">Cerrar sesión</a></li>

</ul>

</nav>

</header>

<main>

<section class="formulario-perdida">

<h2>

✏️ Editar reporte de mascota perdida

</h2>

<p style="margin-bottom:20px;color:#666;">

Actualiza la información del reporte y guarda los cambios.

</p>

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

<div style="display:flex;gap:15px;margin-top:25px;flex-wrap:wrap;">

<button type="submit">

💾 Guardar cambios

</button>

<a
href="perdidas.php"
class="btn"
style="text-decoration:none;display:inline-flex;align-items:center;justify-content:center;">

↩ Volver

</a>

</div>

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