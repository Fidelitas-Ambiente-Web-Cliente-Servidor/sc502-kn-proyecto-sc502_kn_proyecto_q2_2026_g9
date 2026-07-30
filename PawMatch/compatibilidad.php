<?php

include("config/verificar_sesion.php");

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

        <h1>Sistema de Compatibilidad</h1>

        <!-- TARJETAS -->

        <section class="cards">

            <div class="card">

                <i class="fa-solid fa-heart-circle-check"></i>

                <h3>Coincidencias</h3>

                <h2 id="totalCoincidencias">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-dog"></i>

                <h3>Mascotas Analizadas</h3>

                <h2 id="totalMascotas">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-users"></i>

                <h3>Solicitantes</h3>

                <h2 id="totalUsuarios">0</h2>

            </div>

        </section>

        <!-- FORMULARIO -->

        <div class="tabla" style="padding:25px; margin-bottom:30px;">

            <h2 style="margin-bottom:20px;">Buscar Compatibilidad</h2>

            <form id="formCompatibilidad">

                <div class="buscador">

                    <input
                        type="text"
                        id="nombrePersona"
                        placeholder="Nombre del solicitante">

                </div>

                <div class="buscador">

                    <input
                        type="text"
                        id="tipoMascota"
                        placeholder="Tipo de mascota deseada">

                </div>

                <button class="btn" type="submit">
                    Buscar Compatibilidad
                </button>

            </form>

        </div>

        <!-- RESULTADOS -->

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

                <tbody id="resultadoCompatibilidad">

                    <!-- JavaScript insertará los resultados -->

                </tbody>

            </table>

        </section>

    </main>

</div>

<script src="js/compatibilidad.js"></script>

</body>

</html>