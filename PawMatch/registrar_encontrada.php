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

$mensaje="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre=$_POST["nombre"];
    $especie=$_POST["especie"];
    $raza=$_POST["raza"];
    $edad=$_POST["edad"];
    $sexo=$_POST["sexo"];
    $ubicacion=$_POST["ubicacion"];
    $descripcion=$_POST["descripcion"];

    $id_usuario=$_SESSION["id_usuario"];

    $imagen="";

    if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"]==0){

        $carpeta="img/mascotas/";

        if(!is_dir($carpeta)){
            mkdir($carpeta,0777,true);
        }

        $imagen=time()."_".basename($_FILES["imagen"]["name"]);

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            $carpeta.$imagen
        );

    }

    $sql="INSERT INTO mascotas
    (
        nombre,
        especie,
        raza,
        edad,
        sexo,
        estado,
        descripcion,
        ubicacion,
        imagen,
        fecha_publicacion,
        id_usuario
    )
    VALUES
    (
        ?,?,?,?,?, 'Encontrada',
        ?,?,?,NOW(),?
    )";

    $stmt=$conexion->prepare($sql);

    $stmt->bind_param(
        "ssssssssi",
        $nombre,
        $especie,
        $raza,
        $edad,
        $sexo,
        $descripcion,
        $ubicacion,
        $imagen,
        $id_usuario
    );

    if($stmt->execute()){

        $mensaje="Mascota registrada correctamente.";

    }else{

        $mensaje="Ocurrió un error.";

    }

}

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registrar Mascota Encontrada</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet" href="css/perdidas.css">

</head>

<body>

<header>

<nav class="navbar">

<div class="logo">

🐾 PawMatch

</div>

</nav>

</header>

<main>

<section class="perdidas-header">

<h1>

Registrar Mascota Encontrada

</h1>

<p>

Complete la información encontrada.

</p>

</section>

<section class="formulario-perdida">

<h2>

Nueva mascota encontrada

</h2>

<?php if($mensaje!=""){ ?>

<p style="background:#d4edda;padding:15px;border-radius:8px;color:#155724;">

<?php echo $mensaje; ?>

</p>

<?php } ?>

<form method="POST" enctype="multipart/form-data">
    <div class="campo">

<label>

Nombre de la mascota

</label>

<input
type="text"
name="nombre"
required>

</div>

<div class="campo">

<label>

Especie

</label>

<select name="especie">

<option value="Perro">

Perro

</option>

<option value="Gato">

Gato

</option>

<option value="Otro">

Otro

</option>

</select>

</div>

<div class="campo">

<label>

Raza

</label>

<input
type="text"
name="raza">

</div>

<div class="campo">

<label>

Edad

</label>

<input
type="text"
name="edad">

</div>

<div class="campo">

<label>

Sexo

</label>

<select name="sexo">

<option value="Macho">

Macho

</option>

<option value="Hembra">

Hembra

</option>

</select>

</div>

<div class="campo">

<label>

Lugar donde fue encontrada

</label>

<input
type="text"
name="ubicacion"
required>

</div>

<div class="campo" style="grid-column:1/3;">

<label>

Descripción

</label>

<textarea
name="descripcion"
rows="5"></textarea>

</div>

<div class="campo" style="grid-column:1/3;">

<label>

Fotografía

</label>

<input
type="file"
name="imagen"
accept="image/*">

</div>

<button
type="submit">

Registrar Mascota Encontrada

</button>

</form>

<br>

<a
href="encontradas.php"
class="btn">

Volver

</a>

</section>

</main>

<footer>

<p>

© 2026 PawMatch

</p>

</footer>

</body>

</html>