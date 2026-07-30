<?php

include("config/verificar_sesion.php");

if ($_SESSION["tipo_usuario"] != "administrador") {
    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Administrativo | PawMatch</title>

    <link rel="stylesheet" href="css/dashboard.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="dashboard">

    <!-- MENU -->

    <aside class="sidebar">

        <h2>
            <i class="fa-solid fa-paw"></i>
            PawMatch
        </h2>

        <p style="text-align:center;margin-bottom:25px;">
            <strong><?php echo $_SESSION["nombre"]; ?></strong><br>
            <?php echo ucfirst($_SESSION["tipo_usuario"]); ?>
        </p>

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
                    Mascotas Perdidas
                </a>
            </li>

            <li>
                <a href="encontradas.php">
                    <i class="fa-solid fa-cat"></i>
                    Mascotas Encontradas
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
                <a href="perfil.php">
                    <i class="fa-solid fa-user"></i>
                    Perfil
                </a>
            </li>

            <li>
                <a href="historia.php">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Historial
                </a>
            </li>

            <li>
                <a href="admin.php" class="activo">
                    <i class="fa-solid fa-user-shield"></i>
                    Administración
                </a>
            </li>

            <li>
                <a href="logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Cerrar Sesión
                </a>
            </li>

        </ul>

    </aside>

    <!-- CONTENIDO -->

    <main class="main">

        <h1>Panel Administrativo</h1>

        <section class="cards">

            <div class="card">

                <i class="fa-solid fa-users"></i>

                <h3>Usuarios</h3>

                <h2 id="usuarios">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-dog"></i>

                <h3>Mascotas</h3>

                <h2 id="mascotas">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-file-circle-exclamation"></i>

                <h3>Reportes</h3>

                <h2 id="reportes">0</h2>

            </div>

            <div class="card">

                <i class="fa-solid fa-heart-circle-check"></i>

                <h3>Adopciones</h3>

                <h2 id="adopciones">0</h2>

            </div>

        </section>

        <div class="botones">

            <button class="btn" id="btnUsuario">
                Agregar Usuario
            </button>

            <button class="btn" id="btnMascota">
                Registrar Mascota
            </button>

            <button class="btn" id="btnReporte">
                Nuevo Reporte
            </button>

        </div>

        <div class="buscador">

            <input
                type="text"
                id="buscar"
                placeholder="Buscar usuario o mascota...">

        </div>

        <section class="tabla">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody id="tablaAdmin">

                    <!-- JavaScript cargará la información -->

                </tbody>

            </table>

        </section>

    </main>

</div>

<script src="js/admin.js"></script>

</body>

</html>
