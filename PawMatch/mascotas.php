<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PawMatch | Mascotas</title>

    <!-- Estilos generales -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Estilos de mascotas -->
    <link rel="stylesheet" href="css/mascotas.css">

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
                <a class="activo" href="mascotas.php">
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
                <a href="perfil.php">
                    Perfil
                </a>
            </li>

        </ul>

    </nav>

</header>

<main>

<section class="mascotas-header">

    <h1>
        🐶 Mascotas PawMatch
    </h1>

    <p>
        Conoce las mascotas registradas en nuestra plataforma
        y ayuda a encontrarles un hogar.
    </p>

</section>

<section class="busqueda">

    <input
        type="text"
        id="buscarMascota"
        placeholder="Buscar mascota por nombre o raza...">

    <select id="filtroEstado">

        <option value="todos">
            Todas
        </option>

        <option value="disponible">
            Disponible para adopción
        </option>

        <option value="perdida">
            Perdida
        </option>

        <option value="encontrada">
            Encontrada
        </option>

        <option value="adoptada">
            Adoptada
        </option>

    </select>

</section>

<section class="lista-mascotas" id="listaMascotas">

    <!--
        Las mascotas se cargarán aquí
        mediante mascotas.js
    -->

    <div class="card-mascota">

        <img
            src="img/mascotas/perro1.jpg"
            alt="Perro Luna">

        <h2>
            Luna
        </h2>

        <p>
            🐕 Perro
        </p>

        <p>
            Raza: Labrador
        </p>

        <p>
            Edad: 2 años
        </p>

        <span class="estado disponible">
            Disponible
        </span>

        <button>
            Ver información
        </button>

    </div>

    <div class="card-mascota">

        <img
            src="img/mascotas/gato1.jpg"
            alt="Gato Milo">

        <h2>
            Milo
        </h2>

        <p>
            🐈 Gato
        </p>

        <p>
            Raza: Criollo
        </p>

        <p>
            Edad: 1 año
        </p>

        <span class="estado perdida">
            Perdido
        </span>

        <button>
            Ver información
        </button>

    </div>

</section>

</main>

<footer>

    <p>
        © 2026 PawMatch |
        Plataforma de rescate y adopción animal
    </p>

</footer>

<script src="js/mascotas.js"></script>

</body>

</html>