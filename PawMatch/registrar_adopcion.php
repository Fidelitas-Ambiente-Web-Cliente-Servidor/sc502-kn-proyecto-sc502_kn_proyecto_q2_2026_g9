<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

if(
    $_SESSION["tipo_usuario"]!="administrador" &&
    $_SESSION["tipo_usuario"]!="rescatista"
){
    header("Location: dashboard.php");
    exit();
}

$mensaje="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre=$_POST["nombre"];
    $especie=$_POST["especie"];
    $raza=$_POST["raza"];
    $edad=$_POST["edad"];
    $sexo=$_POST["sexo"];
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
        imagen,
        fecha_publicacion,
        id_usuario
    )
    VALUES
    (
        ?,?,?,?,?, 'Disponible',
        ?,?,NOW(),?
    )";

    $stmt=$conexion->prepare($sql);

    $stmt->bind_param(
        "sssssssi",
        $nombre,
        $especie,
        $raza,
        $edad,
        $sexo,
        $descripcion,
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

<title>Registrar Mascota</title>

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

<li>

<a href="dashboard.php">

Dashboard

</a>

</li>

<li>

<a class="activo" href="#">

Registrar Mascota

</a>

</li>

<li>

<a href="adopciones.php">

Volver

</a>

</li>

</ul>

</nav>

</header>

<main>

<section class="perdidas-header">

<h1>

🐾 Registrar Mascota para Adopción

</h1>

<p>

Completa la información de la mascota.

</p>

</section>

<section class="formulario-perdida">

<h2>

Nueva mascota

</h2>

<?php if($mensaje!=""){ ?>

<p style="background:#d4edda;padding:12px;border-radius:8px;color:#155724;margin-bottom:20px;">

<?php echo $mensaje; ?>

</p>

<?php } ?>

<form method="POST" enctype="multipart/form-data">

<div class="campo">

<label>

Nombre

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

<option>Perro</option>

<option>Gato</option>

<option>Otro</option>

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

<option>Macho</option>

<option>Hembra</option>

</select>

</div>

<div class="campo">

<label>

Imagen

</label>

<input
type="file"
name="imagen"
accept="image/*">

</div>

<div class="campo" style="grid-column:1/3;">

<label>

Descripción

</label>

<textarea
name="descripcion"
rows="5"></textarea>

</div>

<button type="submit">

Registrar mascota

</button>

</form>

</section>

</main>

<footer>

<p>

© 2026 PawMatch

</p>

</footer>

</body>

</html>