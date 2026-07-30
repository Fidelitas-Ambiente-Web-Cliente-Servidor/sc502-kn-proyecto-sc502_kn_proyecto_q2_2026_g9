<?php

include("config/verificar_sesion.php");

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | PawMatch</title>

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

        <p style="text-align:center;margin-bottom:25px;">

            <strong><?php echo $_SESSION["nombre"]; ?></strong>

            <br>

            <?php echo ucfirst($_SESSION["tipo_usuario"]); ?>

        </p>

        <ul>

            <li>

                <a href="dashboard.php" class="activo">

                    <i class="fa-solid fa-house"></i>

                    Dashboard

                </a>

            </li>

            <?php if($_SESSION["tipo_usuario"]=="administrador"){ ?>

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

            <?php } ?>

            <li>

                <a href="adopciones.php">

                    <i class="fa-solid fa-heart"></i>

                    Adopciones

                </a>

            </li>

            <li>

                <a href="compatibilidad.php">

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

                    Cerrar Sesión

                </a>

            </li>

        </ul>

    </aside>
    <main class="main">

    <h1>

        Bienvenido, <?php echo $_SESSION["nombre"]; ?>

    </h1>

    <p style="margin-bottom:25px;">

        Tipo de usuario:

        <strong><?php echo ucfirst($_SESSION["tipo_usuario"]); ?></strong>

    </p>

    <!-- TARJETAS -->

    <section class="cards">

        <div class="card">

            <i class="fa-solid fa-dog"></i>

            <h3>Mascotas Registradas</h3>

            <h2 id="totalMascotas">0</h2>

        </div>

        <div class="card">

            <i class="fa-solid fa-heart"></i>

            <h3>Adopciones</h3>

            <h2 id="totalAdopciones">0</h2>

        </div>

        <div class="card">

            <i class="fa-solid fa-location-dot"></i>

            <h3>Reportes</h3>

            <h2 id="totalReportes">0</h2>

        </div>

        <div class="card">

            <i class="fa-solid fa-users"></i>

            <h3>Usuarios</h3>

            <h2 id="totalUsuarios">0</h2>

        </div>

    </section>

    <!-- BOTONES -->

    <div class="botones">

        <?php if($_SESSION["tipo_usuario"]=="administrador"){ ?>

            <button class="btn" onclick="location.href='perdidas.php'">

                Mascotas Perdidas

            </button>

            <button class="btn" onclick="location.href='encontradas.php'">

                Mascotas Encontradas

            </button>

            <button class="btn" onclick="location.href='admin.php'">

                Administración

            </button>

        <?php } ?>

        <button class="btn" onclick="location.href='adopciones.php'">

            Adopciones

        </button>

        <button class="btn" onclick="location.href='compatibilidad.php'">

            Compatibilidad

        </button>

        <button class="btn" onclick="location.href='perfil.php'">

            Mi Perfil

        </button>

    </div>

    <!-- BUSCADOR -->

    <div class="buscador">

        <input
            type="text"
            id="buscarMascota"
            placeholder="Buscar mascota por nombre...">

    </div>

    <!-- TABLA -->

    <section class="tabla">

        <table>

            <thead>

                <tr>

                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Edad</th>
                    <th>Estado</th>

                </tr>

            </thead>

            <tbody id="tablaMascotas">

            </tbody>

        </table>

    </section>

</main>

</div>

<script src="js/dashboard.js"></script>

</body>

</html>