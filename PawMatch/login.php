<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar Sesión | PawMatch</title>

    <link rel="stylesheet" href="css/login.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="login-container">

    <div class="logo">

        <i class="fa-solid fa-paw"></i>

        <h1>PawMatch</h1>

        <p>Inicia sesión para continuar</p>

    </div>

    <div class="error" id="error"></div>

    <div class="success" id="success"></div>

    <form id="loginForm">

        <div class="campo">

            <label for="correo">Correo Electrónico</label>

            <input
                type="email"
                id="correo"
                placeholder="correo@ejemplo.com"
                required>

        </div>

        <div class="campo">

            <label for="password">Contraseña</label>

            <input
                type="password"
                id="password"
                placeholder="********"
                required>

        </div>

        <button type="submit">

            <i class="fa-solid fa-right-to-bracket"></i>

            Iniciar Sesión

        </button>

    </form>

    <div class="links">

        <a href="registro.php">

            Crear Cuenta

        </a>

        <a href="index.php">

            Volver al Inicio

        </a>

    </div>

</div>

<script src="js/login.js"></script>

</body>

</html>