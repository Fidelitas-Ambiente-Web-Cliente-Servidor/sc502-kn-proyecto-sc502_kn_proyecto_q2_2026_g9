<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if(
    $_SESSION["tipo_usuario"]!="administrador" &&
    $_SESSION["tipo_usuario"]!="rescatista"
){
    header("Location: encontradas.php");
    exit();
}

if(!isset($_GET["id"])){

    header("Location: encontradas.php");
    exit();

}

$id = intval($_GET["id"]);

$stmt = $conexion->prepare("
SELECT *
FROM mascotas
WHERE id_mascota=?
AND estado='Encontrada'
");

$stmt->bind_param("i",$id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows==0){

    header("Location: encontradas.php");
    exit();

}

$mascota = $resultado->fetch_assoc();

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre = trim($_POST["nombre"]);
    $especie = $_POST["especie"];
    $raza = trim($_POST["raza"]);
    $edad = trim($_POST["edad"]);
    $sexo = $_POST["sexo"];
    $ubicacion = trim($_POST["ubicacion"]);
    $descripcion = trim($_POST["descripcion"]);

    $stmt = $conexion->prepare("
    UPDATE mascotas
    SET
        nombre=?,
        especie=?,
        raza=?,
        edad=?,
        sexo=?,
        ubicacion=?,
        descripcion=?
    WHERE id_mascota=?
    ");

    $stmt->bind_param(
        "sssssssi",
        $nombre,
        $especie,
        $raza,
        $edad,
        $sexo,
        $ubicacion,
        $descripcion,
        $id
    );

    if($stmt->execute()){

        header("Location: encontradas.php?mensaje=editada");
        exit();

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Editar Mascota Encontrada | PawMatch</title>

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

<li><a href="perdidas.php">Perdidas</a></li>

<li><a class="activo" href="encontradas.php">Encontradas</a></li>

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

✏️ Editar Mascota Encontrada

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

Especie

</label>

<select name="especie">

<option value="Perro" <?php if($mascota["especie"]=="Perro") echo "selected"; ?>>

Perro

</option>

<option value="Gato" <?php if($mascota["especie"]=="Gato") echo "selected"; ?>>

Gato

</option>

<option value="Otro" <?php if($mascota["especie"]=="Otro") echo "selected"; ?>>

Otro

</option>

</select>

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

Sexo

</label>

<select name="sexo">

<option value="Macho" <?php if($mascota["sexo"]=="Macho") echo "selected"; ?>>

Macho

</option>

<option value="Hembra" <?php if($mascota["sexo"]=="Hembra") echo "selected"; ?>>

Hembra

</option>

</select>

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
href="encontradas.php"
class="btn"
style="text-decoration:none;display:flex;align-items:center;justify-content:center;">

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