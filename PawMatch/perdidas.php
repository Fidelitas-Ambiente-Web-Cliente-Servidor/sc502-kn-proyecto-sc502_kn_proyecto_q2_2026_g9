<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PawMatch | Mascotas Perdidas</title>

    <!-- CSS General -->
    <link rel="stylesheet" href="css/style.css">

    <!-- CSS Perdidas -->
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
                <a href="mascotas.php">
                    Mascotas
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
                <a href="mapa.php">
                    Mapa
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

    <h1>
        🚨 Reportar Mascota Perdida
    </h1>

    <p>
        Ayuda a encontrar una mascota compartiendo
        información importante.
    </p>

</section>

<section class="formulario-perdida">

    <h2>
        Registrar pérdida
    </h2>

    <form id="formPerdida">

        <label for="nombre">
            Nombre de la mascota
        </label>

        <input
            type="text"
            id="nombre"
            placeholder="Ejemplo: Luna"
            required>

        <label for="tipo">
            Tipo de animal
        </label>

        <select id="tipo">

            <option>
                Perro
            </option>

            <option>
                Gato
            </option>

            <option>
                Otro
            </option>

        </select>

        <label for="raza">
            Raza
        </label>

        <input
            type="text"
            id="raza"
            placeholder="Ejemplo: Labrador">

        <label for="color">
            Color
        </label>

        <input
            type="text"
            id="color"
            placeholder="Color de la mascota">

        <label for="fecha">
            Fecha de pérdida
        </label>

        <input
            type="date"
            id="fecha">

        <label for="ubicacion">
            Última ubicación conocida
        </label>

        <input
            type="text"
            id="ubicacion"
            placeholder="Ejemplo: San José">

        <label for="descripcion">
            Descripción
        </label>

        <textarea
            id="descripcion"
            placeholder="Características de la mascota..."></textarea>

        <label for="imagen">
            Imagen de la mascota
        </label>

        <input
            type="file"
            id="imagen"
            accept="image/*">

        <button type="submit">
            Registrar mascota perdida
        </button>

    </form>

</section>

<section class="lista-perdidas">

    <h2>
        Mascotas reportadas como perdidas
    </h2>

    <div id="contenedorPerdidas">

        <div class="card-perdida">

            <img
                src="img/mascotas/perdida1.jpg"
                alt="Mascota perdida">

            <h3>
                Max
            </h3>

            <p>
                🐕 Perro - Pastor Alemán
            </p>

            <p>
                📍 Última ubicación:
                San José
            </p>

            <p>
                📅 Fecha:
                05/07/2026
            </p>

            <span class="estado perdida">
                Perdido
            </span>

            <button>
                Contactar dueño
            </button>

        </div>

    </div>

</section>

</main>

<footer>

    <p>
        © 2026 PawMatch |
        Ayudando a reunir mascotas con sus familias
    </p>

</footer>

<script src="js/perdidas.js"></script>

</body>

</html>