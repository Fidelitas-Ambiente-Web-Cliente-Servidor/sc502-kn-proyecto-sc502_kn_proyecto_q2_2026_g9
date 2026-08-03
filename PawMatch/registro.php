<?php

include("config/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];
    $confirmarPassword = $_POST["confirmarPassword"];
    $telefono = trim($_POST["telefono"]);
    $ubicacion = trim($_POST["ubicacion"]);
    $tipoUsuario = $_POST["tipoUsuario"];

    /* FOTO */

    $foto = "perfil.png";

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {

        $carpeta = "img/usuarios/";

        if (!is_dir($carpeta)) {

            mkdir($carpeta, 0777, true);

        }

        $extension = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

        $foto = time() . "_" . uniqid() . "." . $extension;

        move_uploaded_file(

            $_FILES["foto"]["tmp_name"],

            $carpeta . $foto

        );

    }

    if ($password != $confirmarPassword) {

        $mensaje = "Las contraseñas no coinciden.";

    } else {

        $consulta = $conexion->prepare(

            "SELECT id_usuario
             FROM usuarios
             WHERE correo=?"

        );

        $consulta->bind_param("s", $correo);

        $consulta->execute();

        $consulta->store_result();

        if ($consulta->num_rows > 0) {

            $mensaje = "Ese correo ya está registrado.";

        } else {

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $insertar = $conexion->prepare(

                "INSERT INTO usuarios
                (
                    nombre,
                    correo,
                    contrasena,
                    telefono,
                    ubicacion,
                    tipo_usuario,
                    foto
                )
                VALUES
                (
                    ?,?,?,?,?,?,?
                )"

            );

            $insertar->bind_param(

                "sssssss",

                $nombre,
                $correo,
                $passwordHash,
                $telefono,
                $ubicacion,
                $tipoUsuario,
                $foto

            );

            if ($insertar->execute()) {

                $mensaje = "Usuario registrado correctamente.";

            } else {

                $mensaje = "Error al registrar usuario.";

            }

            $insertar->close();

        }

        $consulta->close();

    }

}

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PawMatch | Registro</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="css/registro.css">

</head>

<body>

<header>

    <nav class="navbar">

        <div class="logo">

            🐾 PawMatch

        </div>

        <ul class="menu">

            <li><a href="index.php">Inicio</a></li>

            <li><a href="login.php">Iniciar sesión</a></li>

            <li><a class="activo" href="registro.php">Registro</a></li>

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

Únete a nuestra comunidad.

</p>

<?php if($mensaje!=""){ ?>

<p id="mensajeRegistro">

<?php echo $mensaje; ?>

</p>

<?php } ?>

<form
method="POST"
action=""
enctype="multipart/form-data">

<label>

Foto de perfil

</label>

<input
type="file"
name="foto"
accept="image/*">

<label>

Nombre completo

</label>

<input
type="text"
name="nombre"
required>

<label>

Correo electrónico

</label>

<input
type="email"
name="correo"
required>

<label>

Contraseña

</label>

<input
type="password"
name="password"
required>

<label>

Confirmar contraseña

</label>

<input
type="password"
name="confirmarPassword"
required>

<label>

Teléfono

</label>

<input
type="text"
name="telefono">

<label>

Ubicación

</label>

<input
type="text"
name="ubicacion">

<label>

Tipo de usuario

</label>

<select
name="tipoUsuario"
required>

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

<button
type="submit">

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

© 2026 PawMatch | Conectando mascotas con personas responsables

</p>

</footer>

</body>

</html>