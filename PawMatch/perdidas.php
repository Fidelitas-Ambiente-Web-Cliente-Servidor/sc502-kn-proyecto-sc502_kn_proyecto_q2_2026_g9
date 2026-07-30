<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $especie = $_POST["tipo"];
    $raza = $_POST["raza"];
    $edad = $_POST["edad"];
    $sexo = $_POST["sexo"];
    $descripcion = $_POST["descripcion"];
    $ubicacion = $_POST["ubicacion"];
    $fecha_perdida = $_POST["fecha"];
    $id_usuario = $_SESSION["id_usuario"];

    $imagen = "";

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {

        $carpeta = "img/mascotas/";

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $imagen = time() . "_" . basename($_FILES["imagen"]["name"]);

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            $carpeta . $imagen
        );
    }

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
        ?, ?, ?, ?, ?,
        'Perdida',
        ?, ?, ?, ?, NOW(), ?
    )";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "sssssssssi",
        $nombre,
        $especie,
        $raza,
        $edad,
        $sexo,
        $descripcion,
        $ubicacion,
        $fecha_perdida,
        $imagen,
        $id_usuario
    );

    if ($stmt->execute()) {

        $mensaje = "Mascota registrada correctamente.";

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
                <a href="perfil.php">
                    Perfil
                </a>
            </li>

        </ul>

    </nav>

</header>

<main>

<section class="perdidas-header">

    <h1>🚨 Reportar Mascota Perdida</h1>

    <p>
        Ayuda a encontrar una mascota compartiendo información importante.
    </p>

</section>

<section class="formulario-perdida">

<h2>Registrar pérdida</h2>

<?php if($mensaje!=""){ ?>

<p style="background:#d4edda;padding:12px;border-radius:5px;color:#155724;">
    <?php echo $mensaje; ?>
</p>

<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>Nombre de la mascota</label>

<input
type="text"
name="nombre"
required>

<label>Tipo de animal</label>

<select name="tipo">

<option value="Perro">Perro</option>

<option value="Gato">Gato</option>

<option value="Otro">Otro</option>

</select>

<label>Raza</label>

<input
type="text"
name="raza">

<label>Edad</label>

<input
type="text"
name="edad">

<label>Sexo</label>

<select name="sexo">

<option value="Macho">Macho</option>

<option value="Hembra">Hembra</option>

</select>

<label>Fecha de pérdida</label>

<input
type="date"
name="fecha"
required>

<label>Última ubicación conocida</label>

<input
type="text"
name="ubicacion"
required>

<label>Descripción</label>

<textarea
name="descripcion"
rows="5"></textarea>

<label>Imagen</label>

<input
type="file"
name="imagen"
accept="image/*">

<button type="submit">

Registrar mascota perdida

</button>

</form>

</section>

<section class="lista-perdidas">

    <h2>Mascotas reportadas como perdidas</h2>

    <div id="contenedorPerdidas">

<?php

$sql = "SELECT m.*, u.nombre AS usuario
        FROM mascotas m
        INNER JOIN usuarios u
        ON m.id_usuario = u.id_usuario
        WHERE m.estado='Perdida'
        ORDER BY m.fecha_publicacion DESC";

$resultado = $conexion->query($sql);

if($resultado->num_rows > 0){

while($fila = $resultado->fetch_assoc()){

?>

<div class="card-perdida">

    <?php if($fila["imagen"]!=""){ ?>

        <img
        src="img/mascotas/<?php echo $fila["imagen"]; ?>"
        alt="<?php echo $fila["nombre"]; ?>">

    <?php } ?>

    <h3>

        <?php echo $fila["nombre"]; ?>

    </h3>

    <p>

        🐾 <?php echo $fila["especie"]; ?>

        <?php echo $fila["raza"]; ?>

    </p>

    <p>

        📍 <?php echo $fila["ubicacion"]; ?>

    </p>

    <p>

        📅 <?php echo $fila["fecha_perdida"]; ?>

    </p>

    <p>

        👤 Publicado por:

        <?php echo $fila["usuario"]; ?>

    </p>

    <p>

        <?php echo $fila["descripcion"]; ?>

    </p>

    <span class="estado perdida">

        <?php echo $fila["estado"]; ?>

    </span>

</div>

<?php

}

}else{

echo "<p>No hay mascotas reportadas.</p>";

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