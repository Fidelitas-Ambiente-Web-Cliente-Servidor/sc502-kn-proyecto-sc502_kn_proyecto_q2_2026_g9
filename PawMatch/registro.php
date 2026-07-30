<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PawMatch | Registro</title>

    <!-- CSS General -->
    <link rel="stylesheet" href="css/style.css">

    <!-- CSS Registro -->
    <link rel="stylesheet" href="css/registro.css">

</head>

<body>

<header>

    <nav class="navbar">

        <div class="logo">
            🐾 PawMatch
        </div>

        <ul class="menu">

            <li>
                <a href="index.php">
                    Inicio
                </a>
            </li>

            <li>
                <a href="login.php">
                    Iniciar sesión
                </a>
            </li>

            <li>
                <a class="activo" href="registro.php">
                    Registro
                </a>
            </li>

        </ul>

    </nav>

</header>

<main>

<section class="registro-container">

    <div class="registro-card">

        <h1>
            Crear cuenta PawMatch 🐾
        </h1>

        <p>
            Únete a nuestra comunidad y ayuda a salvar vidas.
        </p>

        <form id="formRegistro">

            <label for="nombre">
                Nombre completo
            </label>

            <input
                type="text"
                id="nombre"
                placeholder="Ejemplo: Guillermo Salazar"
                required>

            <label for="correo">
                Correo electrónico
            </label>

            <input
                type="email"
                id="correo"
                placeholder="correo@email.com"
                required>

            <label for="password">
                Contraseña
            </label>

            <input
                type="password"
                id="password"
                placeholder="Crear contraseña"
                required>

            <label for="confirmarPassword">
                Confirmar contraseña
            </label>

            <input
                type="password"
                id="confirmarPassword"
                placeholder="Confirmar contraseña"
                required>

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
                placeholder="Ejemplo: San José">

            <label for="tipoUsuario">
                Tipo de usuario
            </label>

            <select id="tipoUsuario">

                <option value="">
                    Seleccione una opción
                </option>

                <option value="adoptante">
                    Adoptante
                </option>

                <option value="rescatista">
                    Rescatista
                </option>

                <option value="administrador">
                    Administrador
                </option>

            </select>

            <label for="imagen">
                Foto de perfil
            </label>

            <input
                type="file"
                id="imagen"
                accept="image/*">

            <div id="mensajeRegistro"></div>

            <button type="submit">
                Crear cuenta
            </button>

        </form>

        <p class="enlace-login">

            ¿Ya tienes cuenta?

            <a href="login.php">
                Inicia sesión aquí
            </a>

        </p>

    </div>

</section>

</main>

<footer>

    <p>
        © 2026 PawMatch |
        Conectando mascotas con personas responsables
    </p>

</footer>

<script src="js/login.js"></script>

</body>

</html>