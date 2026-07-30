<?php

include("config/verificar_sesion.php");

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Adopciones | PawMatch</title>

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
                    <i class="fa-solid fa-dog"></i>
                    Perdidas
                </a>
            </li>

            <li>
                <a href="encontradas.php">
                    <i class="fa-solid fa-cat"></i>
                    Encontradas
                </a>
            </li>

            <li>
                <a href="adopciones.php" class="activo">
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

            <li>
                <a href="admin.php">
                    <i class="fa-solid fa-user-shield"></i>
                    Administración
                </a>
            </li>

            <li>
                <a href="index.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Salir
                </a>
            </li>

        </ul>

    </aside>

    <!-- CONTENIDO -->

    <main class="main">

        <h1>Centro de Adopciones</h1>

        <div class="cards">

            <div class="card">

                <i class="fa-solid fa-heart"></i>

                <h3>Mascotas Disponibles</h3>

                <h2 id="totalDisponibles">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-house"></i>

                <h3>Adoptadas</h3>

                <h2 id="totalAdoptadas">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-file-signature"></i>

                <h3>Solicitudes</h3>

                <h2 id="totalSolicitudes">0</h2>

            </div>

        </div>

        <div class="buscador">

            <input
                type="text"
                id="buscarMascota"
                placeholder="Buscar mascota...">

        </div>

        <div class="botones">

            <button class="btn" id="btnNuevaSolicitud">
                Nueva Solicitud
            </button>

            <button class="btn" id="btnActualizar">
                Actualizar
            </button>

        </div>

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
                        <th>Acción</th>

                    </tr>

                </thead>

                <tbody id="tablaAdopciones">

                    <!-- JavaScript cargará la información -->

                </tbody>

            </table>

        </section>

    </main>

</div>

<script src="js/adopciones.js"></script>

</body>

</html>