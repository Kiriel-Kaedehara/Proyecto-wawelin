<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/home.css">
    <title>Nexus Enigma 404</title>
</head>
<body>
    <div id="linterna"></div>
    <header class="bienvenida">
        <h1>Bienvenido RøøtGhø§t</h1>
</header>

    <?php
    if (isset($_SESSION['inicio']) && (time() - $_SESSION['inicio']) > 10000) {
        // Destruir sesión
        session_unset();
        session_destroy();

        // Redirigir al login
        header("Location: index.php?expirado=1");
        exit;
    }
    ?>

    <script>
        let usuarioSesion = "<?php echo isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'Invitado'; ?>";
        let usuarioCookie = "<?php echo isset($_COOKIE['usuario']) ? $_COOKIE['usuario'] : 'Sin cookie'; ?>";
        alert("Hola " + usuarioSesion + ", bienvenido de nuevo.");
        alert("Cookie dice: " + usuarioCookie);
        const linterna = document.getElementById('linterna');
        document.addEventListener('mousemove', function(e) {
        linterna.style.background = `radial-gradient(circle 100px at ${e.clientX}px ${e.clientY}px, orange, transparent 15000px)`;
    });
    </script>
    <br>
    <a href="logout.php">Cerrar sesión y borrar cookie</a>
</body>
</html>