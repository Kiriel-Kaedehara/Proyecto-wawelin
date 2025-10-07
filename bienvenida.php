<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nexus Enigma 404</title>
</head>
<body>
    <h2>Bienvenido RøøtGhø§t</h2>

    <?php
    // comprobar si la variable reservada sesion tiene un usuario
    if (isset($_SESSION['usuario'])) {
        echo "<p>Hola <strong>" . $_SESSION['usuario'] . "</strong>, tu nombre está guardado en la sesión.</p>";
    } else {
        echo "<p>No hay sesión activa.</p>";
    }

    // Mostrar desde cookie
    if (isset($_COOKIE['usuario'])) {
        echo "<p>También te recordamos con una cookie: <strong>" . $_COOKIE['usuario'] . "</strong></p>";
    } else {
        echo "<p>No hay cookie guardada.</p>";
    }
    // comprobar si la hora actual - la hora en la que se inicio sesion es mayor que 10, si es mayor
    // se redirige al usuario a la pagina de inicio con el parametro de expirado=1
    // al no ser responsive, hay que recargar la pagina para comprobar esa diferencia de tiempo
    if (isset($_SESSION['inicio']) && (time() - $_SESSION['inicio']) > 10) {
        // Destruir sesión
        session_unset();
        session_destroy();

        // Redirigir al login
        header("Location: index.php?expirado=1");
        exit;
    }
    ?>

    <br>
    <a href="logout.php">Cerrar sesión y borrar cookie</a>
</body>
</html>