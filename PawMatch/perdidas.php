<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $especie = $_POST["tipo"];
    $raza = trim($_POST["raza"]);
    $edad = trim($_POST["edad"]);
    $sexo = $_POST["sexo"];
    $descripcion = trim($_POST["descripcion"]);
    $ubicacion = trim($_POST["ubicacion"]);
    $fecha_perdida = $_POST["fecha"];
    $id_usuario = $_SESSION["id_usuario"];

    $imagen = "";

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {

        $carpeta = "img/mascotas/";

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $extension = strtolower(
            pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION)
        );

        $imagen = time() . "_" . uniqid() . "." . $extension;

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            $carpeta . $imagen
        );
    }

    $estado = "Perdida";

    $sql = "INSERT INTO mascotas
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
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?
    )";

    $stmt = $conexion->prepare($sql);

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

    if ($stmt->execute()) {

        // Evita duplicar registros al actualizar la página
        header("Location: perdidas.php?ok=1");
        exit();

    } else {

        $mensaje = "Error al registrar la mascota.";

    }

}
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

            <li>

                <a href="dashboard.php">

                    Inicio

                </a>

            </li>

            <li>

                <a class="activo" href="perdidas.php">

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

                <a href="perfil.php">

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

<section class="perdidas-header">

    <h1>

        🚨 Reportar Mascota Perdida

    </h1>

    <p>

        Ayuda a encontrar una mascota compartiendo información importante.

    </p>

</section>

<section class="formulario-perdida">

<h2>

Registrar pérdida

</h2>

<?php if(isset($_GET["ok"])){ ?>

<div
style="background:#d4edda;
color:#155724;
padding:15px;
border-radius:10px;
margin-bottom:20px;">

Mascota registrada correctamente.

</div>

<?php } ?>

<?php if($mensaje!=""){ ?>

<div
style="background:#f8d7da;
color:#721c24;
padding:15px;
border-radius:10px;
margin-bottom:20px;">

<?php echo $mensaje; ?>

</div>

<?php } ?>

<form
method="POST"
enctype="multipart/form-data">

<label>

Nombre de la mascota

</label>

<input
type="text"
name="nombre"
required>

<label>

Tipo de animal

</label>

<select
name="tipo">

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

<label>

Raza

</label>

<input
type="text"
name="raza">

<label>

Edad

</label>

<input
type="text"
name="edad">

<label>

Sexo

</label>

<select
name="sexo">

<option value="Macho">

Macho

</option>

<option value="Hembra">

Hembra

</option>

</select>

<label>

Fecha de pérdida

</label>

<input
type="date"
name="fecha"
required>

<label>

Última ubicación conocida

</label>

<input
type="text"
name="ubicacion"
required>

<label>

Descripción

</label>

<textarea
name="descripcion"
rows="5"></textarea>

<label>

Fotografía

</label>

<input
type="file"
name="imagen"
accept="image/*">

<button
type="submit">

Registrar mascota perdida

</button>

</form>

</section>
<section class="lista-perdidas">

<h2>

Mascotas reportadas como perdidas

</h2>

<div class="contenedor-tarjetas">

<?php

$sql = "
SELECT
m.*,
u.nombre AS usuario
FROM mascotas m
INNER JOIN usuarios u
ON m.id_usuario=u.id_usuario
WHERE m.estado='Perdida'
ORDER BY m.fecha_publicacion DESC";

$resultado = $conexion->query($sql);

if($resultado->num_rows > 0){

while($fila = $resultado->fetch_assoc()){

?>

<div class="card-perdida">

<?php if(!empty($fila["imagen"])){ ?>

<img
src="img/mascotas/<?php echo $fila["imagen"]; ?>"
alt="<?php echo $fila["nombre"]; ?>">

<?php }else{ ?>

<img
src="img/mascotas/default.jpg"
alt="Mascota">

<?php } ?>

<h3>

<?php echo $fila["nombre"]; ?>

</h3>

<p>

🐾

<?php echo $fila["especie"]; ?>

<?php echo $fila["raza"]; ?>

</p>

<p>

📍

<?php echo $fila["ubicacion"]; ?>

</p>

<p>

📅

<?php echo $fila["fecha_perdida"]; ?>

</p>

<p>

👤 Publicado por:

<strong>

<?php echo $fila["usuario"]; ?>

</strong>

</p>

<p>

<?php echo $fila["descripcion"]; ?>

</p>

<?php if($fila["id_usuario"] == $_SESSION["id_usuario"]){ ?>

<div style="margin-top:15px;display:flex;gap:10px;flex-wrap:wrap;">

<a
href="editar_perdida.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn">

✏️ Editar

</a>

<a
href="eliminar_perdida.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn"
onclick="return confirm('¿Eliminar este reporte?');">

🗑️ Eliminar

</a>

<a
href="marcar_encontrada.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn">

✅ Marcar encontrada

</a>

</div>

<p style="margin-top:10px;color:#2E8B57;font-weight:bold;">

Este es tu reporte.

</p>

<?php } ?>

<span class="estado perdida">

<?php echo $fila["estado"]; ?>

</span>

</div>

<?php

}

}else{

?>

<p>

No hay mascotas reportadas como perdidas.

</p>

<?php

}

?>

</div>

</section>

</main>

<footer>

<p>

© 2026 PawMatch | Ayudando a reunir mascotas con sus familias

</p>

</footer>

</body>

</html>