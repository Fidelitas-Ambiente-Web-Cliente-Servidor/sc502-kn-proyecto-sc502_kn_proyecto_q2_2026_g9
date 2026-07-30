<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawMatch | Inicio</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body>

    <!-- ================= NAVBAR ================= -->

    <header>

        <nav class="navbar">

            <div class="logo">
                <i class="fa-solid fa-paw"></i>
                <span>PawMatch</span>
            </div>

            <ul class="menu">

                <li><a href="index.php" class="activo">Inicio</a></li>

                <li><a href="login.php">Iniciar Sesión</a></li>

                <li><a href="registro.php">Registrarse</a></li>

                <li><a href="dashboard.php">Dashboard</a></li>

            </ul>

        </nav>

    </header>

    <!-- ================= HERO ================= -->

    <section class="hero">

        <div class="hero-texto">

            <h1>Encuentra, rescata y adopta una mascota</h1>

            <p>
                PawMatch conecta personas con mascotas perdidas,
                encontradas y en adopción mediante una plataforma
                inteligente y fácil de utilizar.
            </p>

            <div class="botones">

                <a href="registro.php" class="btn btn-principal">
                    Comenzar
                </a>

                <a href="dashboard.php" class="btn btn-secundario">
                    Ver Mascotas
                </a>

            </div>

        </div>

        <div class="hero-img">

            <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?w=700"
                alt="Perro">

        </div>

    </section>

    <!-- ================= ESTADISTICAS ================= -->

    <section class="estadisticas">

        <div class="card-estadistica">

            <i class="fa-solid fa-dog"></i>

            <h2 id="totalMascotas">0</h2>

            <p>Mascotas Registradas</p>

        </div>

        <div class="card-estadistica">

            <i class="fa-solid fa-heart"></i>

            <h2 id="totalAdopciones">0</h2>

            <p>Adopciones</p>

        </div>

        <div class="card-estadistica">

            <i class="fa-solid fa-location-dot"></i>

            <h2 id="totalReportes">0</h2>

            <p>Reportes</p>

        </div>

        <div class="card-estadistica">

            <i class="fa-solid fa-users"></i>

            <h2 id="usuarios">0</h2>

            <p>Usuarios</p>

        </div>

    </section>

    <!-- ================= MASCOTAS ================= -->

    <section class="contenedor">

        <h2 class="titulo">
            Mascotas Destacadas
        </h2>

        <div id="contenedorMascotas" class="grid-mascotas">

            <!-- JavaScript cargará las tarjetas -->

        </div>

    </section>

    <!-- ================= SERVICIOS ================= -->

    <section class="servicios">

        <h2>Nuestros Servicios</h2>

        <div class="cards-servicios">

            <div class="servicio">

                <i class="fa-solid fa-magnifying-glass-location"></i>

                <h3>Mascotas Perdidas</h3>

                <p>
                    Reporta y encuentra mascotas mediante
                    ubicación en tiempo real.
                </p>

            </div>

            <div class="servicio">

                <i class="fa-solid fa-house"></i>

                <h3>Adopción Responsable</h3>

                <p>
                    Encuentra una mascota ideal para tu familia.
                </p>

            </div>

            <div class="servicio">

                <i class="fa-solid fa-shield-dog"></i>

                <h3>Rescate</h3>

                <p>
                    Colabora con refugios y personas para rescatar
                    animales en riesgo.
                </p>

            </div>

        </div>

    </section>

    <!-- ================= TESTIMONIOS ================= -->

    <section class="testimonios">

        <h2>Historias de Éxito</h2>

        <div class="cards-testimonios">

            <div class="testimonio">

                <img src="https://randomuser.me/api/portraits/women/12.jpg" alt="María">

                <h3>María Rodríguez</h3>

                <p>
                    Gracias a PawMatch encontré a mi perro
                    después de tres días.
                </p>

            </div>

            <div class="testimonio">

                <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="Carlos">

                <h3>Carlos Gómez</h3>

                <p>
                    Adopté a Luna y todo el proceso fue muy sencillo.
                </p>

            </div>

            <div class="testimonio">

                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Andrea">

                <h3>Andrea Mora</h3>

                <p>
                    Excelente plataforma para ayudar a los animales.
                </p>

            </div>

        </div>

    </section>

    <!-- ================= FOOTER ================= -->

    <footer>

        <h3>PawMatch</h3>

        <p>
            Plataforma Inteligente para el Rescate,
            Búsqueda y Adopción Responsable de Mascotas.
        </p>

        <div class="redes">

            <i class="fab fa-facebook"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-x-twitter"></i>
            <i class="fab fa-youtube"></i>

        </div>

        <p class="copy">
            © 2026 PawMatch | Universidad Fidélitas
        </p>

    </footer>

    <script src="js/app.js"></script>

</body>

</html>
