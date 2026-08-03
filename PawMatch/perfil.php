<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

$id_usuario = $_SESSION["id_usuario"];

$stmt = $conexion->prepare("
SELECT *
FROM usuarios
WHERE id_usuario=?
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$usuario = $stmt->get_result()->fetch_assoc();

$mensaje="";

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

    $sql="
    UPDATE usuarios
    SET
    nombre=?,
    telefono=?,
    ubicacion=?,
    foto=?
    WHERE id_usuario=?";

    $stmt=$conexion->prepare($sql);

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

    $stmt=$conexion->prepare("
    SELECT *
    FROM usuarios
    WHERE id_usuario=?");

    $stmt->bind_param("i",$id_usuario);
    $stmt->execute();

    $usuario=$stmt->get_result()->fetch_assoc();

}

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

👤 <?php echo ucfirst(htmlspecialchars($usuario["tipo_usuario"])); ?>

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

<?php if($mensaje!=""){ ?>

<p style="background:#d4edda;padding:12px;border-radius:8px;color:#155724;">

<?php echo $mensaje; ?>

</p>

<?php } ?>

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
value="<?php echo htmlspecialchars($usuario["nombre"]); ?>">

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

Mis mascotas

</h2>

<div class="contenedor-tarjetas">

<?php

$stmt = $conexion->prepare("
SELECT *
FROM mascotas
WHERE id_usuario=?
ORDER BY fecha_publicacion DESC
");

$stmt->bind_param("i",$id_usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows>0){

while($m=$resultado->fetch_assoc()){

?>

<div class="card">

<?php

if(!empty($m["imagen"])){

?>

<img
src="img/mascotas/<?php echo htmlspecialchars($m["imagen"]); ?>"
alt="<?php echo htmlspecialchars($m["nombre"]); ?>">

<?php

}else{

?>

<img
src="img/mascotas/default.jpg"
alt="Mascota">

<?php

}

?>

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
<strong>

<?php echo htmlspecialchars($m["estado"]); ?>

</strong>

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

<section class="actividad">

<h2>

Información de la cuenta

</h2>

<ul>

<li>

📧
<?php echo htmlspecialchars($usuario["correo"]); ?>

</li>

<li>

📱
<?php echo htmlspecialchars($usuario["telefono"]); ?>

</li>

<li>

📍
<?php echo htmlspecialchars($usuario["ubicacion"]); ?>

</li>

<li>

👤
<?php echo ucfirst(htmlspecialchars($usuario["tipo_usuario"])); ?>

</li>

</ul>

</section>

</main>

<footer>

<p>

© 2026 PawMatch | Plataforma de rescate y adopción animal

</p>

</footer>

</body>

</html>