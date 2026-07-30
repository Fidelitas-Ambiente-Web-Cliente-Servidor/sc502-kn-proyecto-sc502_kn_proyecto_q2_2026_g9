<?php

include("config/verificar_sesion.php");

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PawMatch | Perfil</title>

    <!-- CSS General -->
    <link rel="stylesheet" href="css/style.css">

    <!-- CSS Perfil -->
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
                <a href="mascotas.php">
                    Mascotas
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
                <a href="mapa.php">
                    Mapa
                </a>
            </li>

            <li>
                <a class="activo" href="perfil.php">
                    Perfil
                </a>
            </li>

        </ul>

    </nav>

</header>

<main>

<section class="perfil-header">

    <div class="foto-perfil">

        <img
            src="img/usuarios/perfil.png"
            alt="Foto de usuario">

    </div>

    <div class="datos-principales">

        <h1>
            Guillermo Salazar
        </h1>

        <p>
            👤 Usuario adoptante
        </p>

        <p>
            📍 Costa Rica
        </p>

    </div>

</section>

<section class="informacion">

    <h2>
        Información personal
    </h2>

    <form id="formPerfil">

        <label for="nombre">
            Nombre completo
        </label>

        <input
            type="text"
            id="nombre"
            value="Guillermo Salazar">

        <label for="correo">
            Correo electrónico
        </label>

        <input
            type="email"
            id="correo"
            value="correo@email.com">

        <label for="telefono">
            Teléfono
        </label>

        <input
            type="tel"
            id="telefono"
            placeholder="8888-8888">

        <label for="ubicacion">
            Ubicación
        </label>

        <input
            type="text"
            id="ubicacion"
            value="Costa Rica">

        <label for="tipoUsuario">
            Tipo de usuario
        </label>

        <select id="tipoUsuario">

            <option>
                Adoptante
            </option>

            <option>
                Rescatista
            </option>

        </select>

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

        <div class="card">

            <img
                src="img/mascotas/perro1.jpg"
                alt="Mascota">

            <h3>
                Luna
            </h3>

            <p>
                🐕 Labrador
            </p>

            <p>
                Estado:
                Disponible
            </p>

            <button>
                Ver mascota
            </button>

        </div>

        <div class="card">

            <img
                src="img/mascotas/gato1.jpg"
                alt="Mascota">

            <h3>
                Milo
            </h3>

            <p>
                🐈 Gato criollo
            </p>

            <p>
                Estado:
                Adoptado
            </p>

            <button>
                Ver mascota
            </button>

        </div>

    </div>

</section>

<section class="actividad">

    <h2>
        Actividad reciente
    </h2>

    <ul>

        <li>
            ✅ Solicitud de adopción enviada para Max
        </li>

        <li>
            📍 Reportaste una mascota perdida
        </li>

        <li>
            ❤️ Agregaste una mascota favorita
        </li>

    </ul>

</section>

</main>

<footer>

    <p>
        © 2026 PawMatch |
        Plataforma de rescate y adopción animal
    </p>

</footer>

<script src="js/app.js"></script>

</body>

</html>