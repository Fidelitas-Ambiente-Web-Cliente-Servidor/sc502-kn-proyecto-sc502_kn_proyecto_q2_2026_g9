<?php

include("config/verificar_sesion.php");
include("config/conexion.php");

$tipo_usuario = $_SESSION["tipo_usuario"];

/* ==========================================
   MENSAJES
========================================== */

$mensaje = "";

if(isset($_GET["mensaje"])){

    if($_GET["mensaje"] == "encontrada"){

        $mensaje = "✅ La mascota fue marcada como encontrada correctamente.";

    }

    if($_GET["mensaje"] == "reunida"){

        $mensaje = "🏠 La mascota fue reunida con su familia.";

    }

}

/* ==========================================
   ESTADÍSTICAS
========================================== */

$r = $conexion->query("
    SELECT COUNT(*) AS total
    FROM mascotas
    WHERE estado='Encontrada'
");

$totalEncontradas = $r->fetch_assoc()["total"];


$r = $conexion->query("
    SELECT COUNT(*) AS total
    FROM mascotas
    WHERE estado='Perdida'
");

$totalPerdidas = $r->fetch_assoc()["total"];


$r = $conexion->query("
    SELECT COUNT(*) AS total
    FROM mascotas
    WHERE estado='Reunida'
");

$totalReunidas = $r->fetch_assoc()["total"];


/* ==========================================
   MASCOTAS ENCONTRADAS
========================================== */

$sql = "
SELECT
    m.*,
    u.nombre AS nombre_usuario,
    u.telefono AS telefono_usuario,
    u.correo AS correo_usuario

FROM mascotas m

INNER JOIN usuarios u
    ON m.id_usuario = u.id_usuario

WHERE m.estado='Encontrada'

ORDER BY m.fecha_publicacion DESC
";

$resultado = $conexion->query($sql);

?>
<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Mascotas Encontradas | PawMatch</title>

<link rel="stylesheet"
href="css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

/* ==========================================
   MODAL CONTACTO
========================================== */

.modal-contacto{

    display:none;

    position:fixed;

    z-index:9999;

    left:0;

    top:0;

    width:100%;

    height:100%;

    background:rgba(0,0,0,.55);

    align-items:center;

    justify-content:center;

    padding:20px;

}

.modal-contenido{

    width:100%;

    max-width:500px;

    background:#fff;

    border-radius:20px;

    padding:35px;

    position:relative;

    box-shadow:0 20px 50px rgba(0,0,0,.25);

    animation:aparecer .25s ease;

}

@keyframes aparecer{

    from{

        opacity:0;

        transform:translateY(-20px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}

.cerrar-modal{

    position:absolute;

    right:18px;

    top:15px;

    width:35px;

    height:35px;

    border:none;

    border-radius:50%;

    background:#f1f1f1;

    color:#333;

    font-size:20px;

    cursor:pointer;

}

.cerrar-modal:hover{

    background:#e5e5e5;

}

.modal-contenido h2{

    color:#2E8B57;

    margin-bottom:10px;

}

.modal-contenido h3{

    font-size:24px;

    color:#333;

    margin-bottom:25px;

}

.datos-contacto{

    background:#f5f7fb;

    border-radius:12px;

    padding:20px;

    margin-bottom:25px;

}

.datos-contacto p{

    margin:12px 0;

    color:#444;

}

.acciones-contacto{

    display:flex;

    gap:12px;

    flex-wrap:wrap;

}

.acciones-contacto a{

    text-decoration:none;

    display:inline-block;

}

</style>

</head>

<body>

<div class="dashboard">

<!-- ==========================================
     SIDEBAR
========================================== -->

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

<a href="encontradas.php"
class="activo">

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

<?php if($tipo_usuario=="administrador"){ ?>

<li>

<a href="admin.php">

<i class="fa-solid fa-user-shield"></i>

Administración

</a>

</li>

<?php } ?>

<li>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Cerrar Sesión

</a>

</li>

</ul>

</aside>

<!-- ==========================================
     CONTENIDO PRINCIPAL
========================================== -->

<main class="main">

<h1>

Mascotas Encontradas

</h1>

<?php if($mensaje!=""){ ?>

<div
style="
background:#d4edda;
color:#155724;
padding:15px;
border-radius:10px;
margin-bottom:20px;
font-weight:bold;
">

<?php echo $mensaje; ?>

</div>

<?php } ?>
<section class="cards">

<div class="card">

<i class="fa-solid fa-paw"></i>

<h3>

Total Encontradas

</h3>

<h2>

<?php echo $totalEncontradas; ?>

</h2>

</div>


<div class="card">

<i class="fa-solid fa-triangle-exclamation"></i>

<h3>

Reportes Activos

</h3>

<h2>

<?php echo $totalPerdidas; ?>

</h2>

</div>


<div class="card">

<i class="fa-solid fa-house"></i>

<h3>

Reunidas

</h3>

<h2>

<?php echo $totalReunidas; ?>

</h2>

</div>

</section>


<!-- ==========================================
     BOTONES
========================================== -->

<div class="botones">

<?php

if(
    $tipo_usuario=="administrador" ||
    $tipo_usuario=="rescatista"
){

?>

<button
class="btn"
onclick="location.href='registrar_encontrada.php'">

<i class="fa-solid fa-plus"></i>

Registrar Mascota

</button>

<?php } ?>


<button
class="btn"
onclick="location.reload()">

<i class="fa-solid fa-rotate"></i>

Actualizar

</button>

</div>


<!-- ==========================================
     BUSCADOR
========================================== -->

<div class="buscador">

<input
type="text"
id="buscarMascota"
placeholder="Buscar mascota encontrada...">

</div>
<section class="tabla">

<table>

<thead>

<tr>

<th>Foto</th>

<th>Nombre</th>

<th>Especie</th>

<th>Raza</th>

<th>Lugar</th>

<th>Fecha</th>

<th>Estado</th>

<th>Acción</th>

</tr>

</thead>

<tbody id="tablaMascotas">

<?php

if($resultado->num_rows > 0){

while($fila = $resultado->fetch_assoc()){

?>

<tr class="fila-mascota">

<td>

<?php if(!empty($fila["imagen"])){ ?>

<img
src="img/mascotas/<?php echo htmlspecialchars($fila["imagen"]); ?>"
alt="<?php echo htmlspecialchars($fila["nombre"]); ?>"
width="90"
height="90"
style="
object-fit:cover;
border-radius:10px;
">

<?php }else{ ?>

<img
src="img/mascotas/default.jpg"
alt="Mascota"
width="90"
height="90"
style="
object-fit:cover;
border-radius:10px;
">

<?php } ?>

</td>


<td>

<strong>

<?php echo htmlspecialchars($fila["nombre"]); ?>

</strong>

</td>


<td>

<?php echo htmlspecialchars($fila["especie"]); ?>

</td>


<td>

<?php echo htmlspecialchars($fila["raza"]); ?>

</td>


<td>

📍

<?php echo htmlspecialchars($fila["ubicacion"]); ?>

</td>


<td>

<?php echo htmlspecialchars($fila["fecha_publicacion"]); ?>

</td>


<td>

<span class="estado">

<?php echo htmlspecialchars($fila["estado"]); ?>

</span>

</td>


<td>

<?php

/* ==========================================
   ADMINISTRADOR / RESCATISTA
========================================== */

if(
    $tipo_usuario=="administrador" ||
    $tipo_usuario=="rescatista"
){

?>

<div
style="
display:flex;
gap:8px;
flex-wrap:wrap;
">

<a
href="editar_encontrada.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn">

✏️ Editar

</a>


<a
href="marcar_reunida.php?id=<?php echo $fila["id_mascota"]; ?>"
class="btn"

onclick="
return confirm(
'¿Marcar esta mascota como reunida con su familia?'
);
">

🏠 Reunida

</a>

</div>

<?php

}else{

/* ==========================================
   ADOPTANTE / USUARIO
========================================== */

?>

<button
class="btn"

onclick="
mostrarContacto(
'<?php echo htmlspecialchars($fila["nombre"], ENT_QUOTES); ?>',
'<?php echo htmlspecialchars($fila["nombre_usuario"], ENT_QUOTES); ?>',
'<?php echo htmlspecialchars($fila["telefono_usuario"], ENT_QUOTES); ?>',
'<?php echo htmlspecialchars($fila["correo_usuario"], ENT_QUOTES); ?>'
);
">

📞 Contactar

</button>

<?php

}

?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td
colspan="8"
style="
text-align:center;
padding:30px;
">

🐾 No hay mascotas encontradas registradas.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</section>

</main>

</div>
<!-- ==========================================
     MODAL CONTACTO
========================================== -->

<div
id="modalContacto"
class="modal-contacto">

<div class="modal-contenido">

<button
class="cerrar-modal"
onclick="cerrarContacto()">

×
    
</button>


<h2>

🐾 Contactar sobre una mascota

</h2>


<h3 id="nombreMascota">

</h3>


<div class="datos-contacto">

<p>

👤

<strong>Registrado por:</strong>

<span id="nombreUsuario">

</span>

</p>


<p>

📞

<strong>Teléfono:</strong>

<span id="telefonoUsuario">

</span>

</p>


<p>

📧

<strong>Correo:</strong>

<span id="correoUsuario">

</span>

</p>

</div>


<div class="acciones-contacto">

<a
id="botonLlamar"
class="btn"
href="#">

📞 Llamar

</a>


<a
id="botonCorreo"
class="btn"
href="#">

✉️ Enviar correo

</a>

</div>

</div>

</div>
<script>

/* ==========================================
   ABRIR MODAL DE CONTACTO
========================================== */

function mostrarContacto(
    nombreMascota,
    nombreUsuario,
    telefono,
    correo
){

    document.getElementById("nombreMascota").textContent =
        "🐾 " + nombreMascota;

    document.getElementById("nombreUsuario").textContent =
        nombreUsuario || "No disponible";

    document.getElementById("telefonoUsuario").textContent =
        telefono || "No disponible";

    document.getElementById("correoUsuario").textContent =
        correo || "No disponible";


    /* BOTÓN LLAMAR */

    const botonLlamar =
        document.getElementById("botonLlamar");

    if(telefono){

        botonLlamar.href =
            "tel:" + telefono;

        botonLlamar.style.display =
            "inline-block";

    }else{

        botonLlamar.style.display =
            "none";

    }


    /* BOTÓN CORREO */

    const botonCorreo =
        document.getElementById("botonCorreo");

    if(correo){

        botonCorreo.href =
            "mailto:" + correo;

        botonCorreo.style.display =
            "inline-block";

    }else{

        botonCorreo.style.display =
            "none";

    }


    /* MOSTRAR MODAL */

    document.getElementById("modalContacto").style.display =
        "flex";

}


/* ==========================================
   CERRAR MODAL
========================================== */

function cerrarContacto(){

    document.getElementById("modalContacto").style.display =
        "none";

}


/* ==========================================
   CERRAR AL HACER CLICK FUERA
========================================== */

window.onclick = function(event){

    const modal =
        document.getElementById("modalContacto");

    if(event.target === modal){

        cerrarContacto();

    }

};


/* ==========================================
   BUSCADOR
========================================== */

document
.getElementById("buscarMascota")
.addEventListener("keyup", function(){

    const texto =
        this.value.toLowerCase();

    const filas =
        document.querySelectorAll(".fila-mascota");


    filas.forEach(function(fila){

        const contenido =
            fila.textContent.toLowerCase();

        if(contenido.includes(texto)){

            fila.style.display = "";

        }else{

            fila.style.display = "none";

        }

    });

});

</script>

</body>

</html>