<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

$mensaje="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre=trim($_POST["nombre"]);
    $especie=$_POST["tipo"];
    $raza=trim($_POST["raza"]);
    $edad=trim($_POST["edad"]);
    $sexo=$_POST["sexo"];
    $descripcion=trim($_POST["descripcion"]);
    $ubicacion=trim($_POST["ubicacion"]);
    $fecha_perdida=$_POST["fecha"];

    $id_usuario=$_SESSION["id_usuario"];

    $imagen="";

    if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"]==0){

        $carpeta="img/mascotas/";

        if(!is_dir($carpeta)){
            mkdir($carpeta,0777,true);
        }

        $extension=strtolower(pathinfo($_FILES["imagen"]["name"],PATHINFO_EXTENSION));

        $imagen=time()."_".uniqid().".".$extension;

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            $carpeta.$imagen
        );

    }

    $estado="Perdida";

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
        fecha_perdida,
        imagen,
        fecha_publicacion,
        id_usuario
    )
    VALUES
    (
        ?,?,?,?,?,?,?,?,?,?,NOW(),?
    )";

    $stmt=$conexion->prepare($sql);

    $stmt->bind_param(
        "ssssssssssi",
        $nombre,
        $especie,
        $raza,
        $edad,
        $sexo,
        $estado,
        $descripcion,
        $ubicacion,
        $fecha_perdida,
        $imagen,
        $id_usuario
    );

    if($stmt->execute()){

        header("Location: perdidas.php?ok=1");
        exit();

    }else{

        $mensaje="Error al registrar la mascota.";

    }

}
?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>PawMatch | Mascotas Perdidas</title>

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

<section class="perdidas-header">

<h1>

🚨 Mascotas Perdidas

</h1>

<p>

Consulta los reportes y ayuda a reunir las mascotas con sus familias.

</p>

</section>

<?php

if(
$_SESSION["tipo_usuario"]!="administrador" &&
$_SESSION["tipo_usuario"]!="rescatista"
){

?>

<section class="formulario-perdida">

<h2>

Registrar pérdida

</h2>

<?php if(isset($_GET["ok"])){ ?>

<div style="background:#d4edda;color:#155724;padding:15px;border-radius:10px;margin-bottom:20px;">

✅ Mascota registrada correctamente.

</div>

<?php } ?>

<?php if($mensaje!=""){ ?>

<div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:10px;margin-bottom:20px;">

<?php echo $mensaje; ?>

</div>

<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>Nombre de la mascota</label>

<input type="text" name="nombre" required>

<label>Tipo de animal</label>

<select name="tipo">

<option value="Perro">Perro</option>
<option value="Gato">Gato</option>
<option value="Otro">Otro</option>

</select>

<label>Raza</label>

<input type="text" name="raza">

<label>Edad</label>

<input type="text" name="edad">

<label>Sexo</label>

<select name="sexo">

<option value="Macho">Macho</option>
<option value="Hembra">Hembra</option>

</select>

<label>Fecha de pérdida</label>

<input type="date" name="fecha" required>

<label>Última ubicación conocida</label>

<input type="text" name="ubicacion" required>

<label>Descripción</label>

<textarea name="descripcion" rows="5"></textarea>

<label>Fotografía</label>

<input type="file" name="imagen" accept="image/*">

<button type="submit">

Registrar mascota perdida

</button>

</form>

</section>

<?php

}else{

?>

<div style="width:90%;margin:20px auto;display:flex;justify-content:flex-end;">

<a
href="registrar_encontrada.php"
class="btn">

➕ Registrar mascota encontrada

</a>

</div>

<?php

}

?>
<section class="lista-perdidas">

<h2>

Mascotas reportadas como perdidas

</h2>

<div class="contenedor-tarjetas">

<?php

$sql="
SELECT
m.*,
u.nombre AS usuario
FROM mascotas m
INNER JOIN usuarios u
ON m.id_usuario=u.id_usuario
WHERE m.estado='Perdida'
ORDER BY m.fecha_publicacion DESC
";

$resultado=$conexion->query($sql);

if($resultado->num_rows>0){

while($fila=$resultado->fetch_assoc()){

?>

<div class="card-perdida">

<?php if(!empty($fila["imagen"])){ ?>

<img
src="img/mascotas/<?php echo htmlspecialchars($fila["imagen"]); ?>"
alt="<?php echo htmlspecialchars($fila["nombre"]); ?>">

<?php }else{ ?>

<img
src="img/mascotas/default.jpg"
alt="Mascota">

<?php } ?>

<h3>

<?php echo htmlspecialchars($fila["nombre"]); ?>

</h3>

<p>

🐾
<strong>Especie:</strong>

<?php echo htmlspecialchars($fila["especie"]); ?>

</p>

<p>

🐶
<strong>Raza:</strong>

<?php echo htmlspecialchars($fila["raza"]); ?>

</p>

<p>

📍
<strong>Ubicación:</strong>

<?php echo htmlspecialchars($fila["ubicacion"]); ?>

</p>

<p>

📅
<strong>Fecha:</strong>

<?php echo htmlspecialchars($fila["fecha_perdida"]); ?>

</p>

<p>

👤
<strong>Publicado por:</strong>

<?php echo htmlspecialchars($fila["usuario"]); ?>

</p>

<p>

<?php echo nl2br(htmlspecialchars($fila["descripcion"])); ?>

</p>

<span class="estado perdida">

<?php echo htmlspecialchars($fila["estado"]); ?>

</span>

<?php

$puedeAdministrar = (

    $fila["id_usuario"] == $_SESSION["id_usuario"] ||

    $_SESSION["tipo_usuario"]=="administrador" ||

    $_SESSION["tipo_usuario"]=="rescatista"

);

if($puedeAdministrar){

?>

<div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap;">

<a
href="editar_perdida.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn">

✏️ Editar

</a>

<a
href="eliminar_perdida.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn"
onclick="return confirm('¿Desea eliminar este reporte?');">

🗑️ Eliminar

</a>

<a
href="marcar_encontrada.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn"
onclick="return confirm('¿Marcar esta mascota como encontrada?');">

✅ Marcar encontrada

</a>

</div>

<?php

if($fila["id_usuario"]==$_SESSION["id_usuario"]){

?>

<p style="margin-top:12px;color:#2E8B57;font-weight:bold;">

Este es tu reporte.

</p>

<?php

}else{

?>

<p style="margin-top:12px;color:#0d6efd;font-weight:bold;">

Administrado por <?php echo ucfirst($_SESSION["tipo_usuario"]); ?>.

</p>

<?php

}

}

?>

</div>

<?php

}

}else{

?>

<p style="text-align:center;">

No hay mascotas reportadas como perdidas.

</p>

<?php

}

?>

</div>

</section>
