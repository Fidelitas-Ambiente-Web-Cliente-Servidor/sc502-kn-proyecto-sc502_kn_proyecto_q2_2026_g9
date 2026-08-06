<?php

include("config/conexion.php");

/*==========================
    ESTADÍSTICAS
==========================*/

$r = $conexion->query("
SELECT COUNT(*) total
FROM mascotas
");

$totalMascotas = $r->fetch_assoc()["total"];


$r = $conexion->query("
SELECT COUNT(*) total
FROM solicitudes
");

$totalAdopciones = $r->fetch_assoc()["total"];


$r = $conexion->query("
SELECT COUNT(*) total
FROM mascotas
WHERE estado='Perdida'
");

$totalPerdidas = $r->fetch_assoc()["total"];


$r = $conexion->query("
SELECT COUNT(*) total
FROM mascotas
WHERE estado='Encontrada'
");

$totalEncontradas = $r->fetch_assoc()["total"];


/*==========================
    MASCOTAS DESTACADAS
==========================*/

$sql = "
SELECT *
FROM mascotas
WHERE estado='Disponible'
ORDER BY fecha_publicacion DESC
LIMIT 6
";

$mascotas = $conexion->query($sql);

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PawMatch | Inicio</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<header>

    <nav class="navbar">

        <div class="logo">

            <i class="fa-solid fa-paw"></i>

            <span>

                PawMatch

            </span>

        </div>

        <ul class="menu">

            <li>

                <a
                href="index.php"
                class="activo">

                    Inicio

                </a>

            </li>

            <li>

                <a href="login.php">

                    Iniciar Sesión

                </a>

            </li>

            <li>

                <a href="registro.php">

                    Registrarse

                </a>

            </li>

            <li>

                <a href="dashboard.php">

                    Dashboard

                </a>

            </li>

        </ul>

    </nav>

</header>

<section class="hero">

    <div class="hero-texto">

        <h1>

            Encuentra, rescata y adopta una mascota

        </h1>

        <p>

            PawMatch conecta personas con mascotas perdidas,
            encontradas y en adopción mediante una plataforma
            inteligente y fácil de utilizar.

        </p>

        <div class="botones">

            <a
            href="registro.php"
            class="btn btn-principal">

                Comenzar

            </a>

            <a
            href="adopciones.php"
            class="btn btn-secundario">

                Ver Mascotas

            </a>

        </div>

    </div>

    <div class="hero-img">

        <img
        src="https://images.unsplash.com/photo-1517849845537-4d257902454a?w=700"
        alt="Perro">

    </div>

</section>

<section class="estadisticas">

    <div class="card-estadistica">

        <i class="fa-solid fa-dog"></i>

        <h2>

            <?php echo $totalMascotas; ?>

        </h2>

        <p>

            Mascotas Registradas

        </p>

    </div>

    <div class="card-estadistica">

        <i class="fa-solid fa-heart"></i>

        <h2>

            <?php echo $totalAdopciones; ?>

        </h2>

        <p>

            Adopciones

        </p>

    </div>

    <div class="card-estadistica">

        <i class="fa-solid fa-location-dot"></i>

        <h2>

            <?php echo $totalPerdidas; ?>

        </h2>

        <p>

            Reportes de Pérdida

        </p>

    </div>

    <div class="card-estadistica">

        <i class="fa-solid fa-circle-check"></i>

        <h2>

            <?php echo $totalEncontradas; ?>

        </h2>

        <p>

            Mascotas Encontradas

        </p>

    </div>

</section>

<section class="contenedor">

    <h2 class="titulo">

        Mascotas Destacadas

    </h2>

    <div class="grid-mascotas">
<?php

if($mascotas->num_rows > 0){

while($m = $mascotas->fetch_assoc()){

?>

<div class="card">

<?php if($m["imagen"]!=""){ ?>

<img
src="img/mascotas/<?php echo $m["imagen"]; ?>"
alt="<?php echo $m["nombre"]; ?>">

<?php }else{ ?>

<img
src="img/mascotas/default.jpg"
alt="Mascota">

<?php } ?>

<div class="card-body">

<h3>

<?php echo $m["nombre"]; ?>

</h3>

<p>

<strong>Especie:</strong>

<?php echo $m["especie"]; ?>

</p>

<p>

<strong>Raza:</strong>

<?php echo $m["raza"]; ?>

</p>

<p>

<strong>Edad:</strong>

<?php echo $m["edad"]; ?>

</p>

<p>

<strong>Estado:</strong>

<?php echo $m["estado"]; ?>

</p>

<a
href="adopciones.php"
class="btn">

Ver más

</a>

</div>

</div>

<?php

}

}else{

?>

<p style="text-align:center;width:100%;">

No hay mascotas disponibles en este momento.

</p>

<?php

}

?>

</div>

</section>

<section class="servicios">

<h2>

Nuestros Servicios

</h2>

<div class="cards-servicios">

<div class="servicio">

<i class="fa-solid fa-magnifying-glass-location"></i>

<h3>

Mascotas Perdidas

</h3>

<p>

Reporta mascotas perdidas y ayuda a reunirlas con sus familias.

</p>

</div>

<div class="servicio">

<i class="fa-solid fa-house"></i>

<h3>

Adopción Responsable

</h3>

<p>

Encuentra una mascota ideal y realiza una adopción segura.

</p>

</div>

<div class="servicio">

<i class="fa-solid fa-shield-dog"></i>

<h3>

Rescate

</h3>

<p>

Apoya a rescatistas y organizaciones dedicadas al bienestar animal.

</p>

</div>

</div>

</section>
<section class="testimonios">

<h2>

Historias de Éxito

</h2>

<div class="cards-testimonios">

<div class="testimonio">

<img
src="https://randomuser.me/api/portraits/women/12.jpg"
alt="María">

<h3>

María Rodríguez

</h3>

<p>

Gracias a PawMatch encontré a mi perro después de tres días.

</p>

</div>

<div class="testimonio">

<img
src="https://randomuser.me/api/portraits/men/22.jpg"
alt="Carlos">

<h3>

Carlos Gómez

</h3>

<p>

Adopté a Luna y todo el proceso fue muy sencillo.

</p>

</div>

<div class="testimonio">

<img
src="https://randomuser.me/api/portraits/women/44.jpg"
alt="Andrea">

<h3>

Andrea Mora

</h3>

<p>

Excelente plataforma para ayudar a los animales.

</p>

</div>

</div>

</section>

<footer>

<h3>

🐾 PawMatch

</h3>

<p>

Plataforma Inteligente para el Rescate,
Búsqueda y Adopción Responsable de Mascotas.

</p>

<div class="redes">

<i class="fab fa-facebook"></i>

<i class="fab fa-instagram"></i>

<i class="fab fa-x-twitter"></i>

<i class="fab fa-youtube"></i>

</div>

<p class="copy">

© 2026 PawMatch | Universidad Fidélitas

</p>

</footer>

</body>

</html>



