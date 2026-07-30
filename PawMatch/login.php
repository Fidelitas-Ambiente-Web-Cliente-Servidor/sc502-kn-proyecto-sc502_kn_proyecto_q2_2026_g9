<?php

session_start();

include("config/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];

    $consulta = $conexion->prepare("SELECT id_usuario, nombre, correo, contrasena, tipo_usuario FROM usuarios WHERE correo=?");
    $consulta->bind_param("s", $correo);
    $consulta->execute();

    $resultado = $consulta->get_result();

    if ($resultado->num_rows == 1) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($password, $usuario["contrasena"])) {

            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["correo"] = $usuario["correo"];
            $_SESSION["tipo_usuario"] = $usuario["tipo_usuario"];

            header("Location: dashboard.php");
            exit();

        } else {

            $mensaje = "Contraseña incorrecta.";

        }

    } else {

        $mensaje = "El correo no existe.";

    }

    $consulta->close();

}

?>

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

    <?php if($mensaje!=""){ ?>

        <div class="error" style="display:block;">

            <?php echo $mensaje; ?>

        </div>

    <?php } ?>

    <form method="POST" action="">

        <div class="campo">

            <label>Correo Electrónico</label>

            <input
                type="email"
                name="correo"
                placeholder="correo@ejemplo.com"
                required>

        </div>

        <div class="campo">

            <label>Contraseña</label>

            <input
                type="password"
                name="password"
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

</body>

</html>