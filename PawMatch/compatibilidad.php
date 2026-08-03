<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Compatibilidad | PawMatch</title>

<link rel="stylesheet" href="css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="dashboard">

<aside class="sidebar">

<h2>

<i class="fa-solid fa-paw"></i>

PawMatch

</h2>

<ul>

<li>

<a href="dashboard.php">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

</li>

<li>

<a href="perdidas.php">

<i class="fa-solid fa-triangle-exclamation"></i>

Perdidas

</a>

</li>

<li>

<a href="encontradas.php">

<i class="fa-solid fa-location-dot"></i>

Encontradas

</a>

</li>

<li>

<a href="adopciones.php">

<i class="fa-solid fa-heart"></i>

Adopciones

</a>

</li>

<li>

<a href="compatibilidad.php" class="activo">

<i class="fa-solid fa-handshake"></i>

Compatibilidad

</a>

</li>

<li>

<a href="historia.php">

<i class="fa-solid fa-clock-rotate-left"></i>

Historial

</a>

</li>

<li>

<a href="perfil.php">

<i class="fa-solid fa-user"></i>

Perfil

</a>

</li>

<?php if($_SESSION["tipo_usuario"]=="administrador"){ ?>

<li>

<a href="admin.php">

<i class="fa-solid fa-user-shield"></i>

Administración

</a>

</li>

<?php } ?>

<li>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Cerrar sesión

</a>

</li>

</ul>

</aside>

<main class="main">

<h1>

Compatibilidad de Adopción

</h1>

<p style="margin-bottom:25px;">

Estas son las mascotas disponibles para adopción.

</p>

<section class="cards">

<div class="card">

<i class="fa-solid fa-heart"></i>

<h3>Disponibles</h3>

<h2>

<?php

$r=$conexion->query("SELECT COUNT(*) total
FROM mascotas
WHERE estado='Disponible'");

echo $r->fetch_assoc()["total"];

?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-house"></i>

<h3>Adoptadas</h3>

<h2>

<?php

$r=$conexion->query("SELECT COUNT(*) total
FROM mascotas
WHERE estado='Adoptada'");

echo $r->fetch_assoc()["total"];

?>

</h2>

</div>

<div class="card">

<i class="fa-solid fa-users"></i>

<h3>Usuarios</h3>

<h2>

<?php

$r=$conexion->query("SELECT COUNT(*) total
FROM usuarios");

echo $r->fetch_assoc()["total"];

?>

</h2>

</div>

</section>

<section class="tabla">

<table>

<thead>

<tr>

<th>Foto</th>

<th>Nombre</th>

<th>Especie</th>

<th>Raza</th>

<th>Edad</th>

<th>Compatibilidad</th>

<th>Acción</th>

</tr>

</thead>

<tbody>
    <?php

$sql = "SELECT *
        FROM mascotas
        WHERE estado='Disponible'
        ORDER BY fecha_publicacion DESC";

$resultado = $conexion->query($sql);

if($resultado->num_rows > 0){

    while($fila = $resultado->fetch_assoc()){

        // Compatibilidad simulada
        $compatibilidad = rand(80,100);

?>

<tr>

    <td>

        <?php if($fila["imagen"]!=""){ ?>

            <img
            src="img/mascotas/<?php echo $fila["imagen"]; ?>"
            alt="<?php echo $fila["nombre"]; ?>"
            width="80"
            style="border-radius:10px;">

        <?php }else{ ?>

            Sin imagen

        <?php } ?>

    </td>

    <td>

        <?php echo $fila["nombre"]; ?>

    </td>

    <td>

        <?php echo $fila["especie"]; ?>

    </td>

    <td>

        <?php echo $fila["raza"]; ?>

    </td>

    <td>

        <?php echo $fila["edad"]; ?>

    </td>

    <td>

        <strong style="color:#2E8B57;">

            <?php echo $compatibilidad; ?>%

        </strong>

    </td>

    <td>

    <?php if($_SESSION["tipo_usuario"]=="adoptante"){ ?>

        <form action="solicitar_adopcion.php" method="POST">

            <input
                type="hidden"
                name="id_mascota"
                value="<?php echo $fila["id_mascota"]; ?>">

            <button
                class="btn"
                type="submit">

                Solicitar

            </button>

        </form>

    <?php }else{ ?>

        <a
        class="btn"
        href="adopciones.php">

            Ver

        </a>

    <?php } ?>

    </td>

</tr>

<?php

    }

}else{

?>

<tr>

    <td colspan="7" style="text-align:center;padding:25px;">

        No hay mascotas disponibles para adopción.

    </td>

</tr>

<?php

}

?>

</tbody>

</table>

</section>

</main>

</div>

</body>

</html>