<?php

include("config/verificar_sesion.php");

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Historial | PawMatch</title>

    <link rel="stylesheet" href="css/dashboard.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->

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
                <a href="compatibilidad.php">
                    <i class="fa-solid fa-handshake"></i>
                    Compatibilidad
                </a>
            </li>

            <li>
                <a href="historia.php" class="activo">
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

            <li>
                <a href="admin.php">
                    <i class="fa-solid fa-user-shield"></i>
                    Administración
                </a>
            </li>

            <li>
                <a href="index.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Cerrar Sesión
                </a>
            </li>

        </ul>

    </aside>

    <!-- CONTENIDO -->

    <main class="main">

        <h1>Historial de Adopciones y Reportes</h1>

        <!-- TARJETAS -->

        <section class="cards">

            <div class="card">

                <i class="fa-solid fa-heart-circle-check"></i>

                <h3>Adopciones</h3>

                <h2 id="totalAdopciones">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-file-circle-check"></i>

                <h3>Reportes Cerrados</h3>

                <h2 id="totalReportes">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-calendar-days"></i>

                <h3>Registros</h3>

                <h2 id="totalHistorial">0</h2>

            </div>

        </section>

        <!-- BUSCADOR -->

        <div class="buscador">

            <input
                type="text"
                id="buscarHistorial"
                placeholder="Buscar por mascota, usuario o fecha...">

        </div>

        <!-- TABLA -->

        <section class="tabla">

            <table>

                <thead>

                    <tr>

                        <th>Fecha</th>
                        <th>Mascota</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Estado</th>

                    </tr>

                </thead>

                <tbody id="tablaHistorial">

                    <!-- JavaScript llenará esta tabla -->

                </tbody>

            </table>

        </section>

    </main>

</div>

<script src="js/historial.js"></script>

</body>

</html>