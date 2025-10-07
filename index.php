<?php session_start(); 
    // isset: comprueba si una variable, objeto, array tiene algun valor
    if (isset($_POST['enviar'])) {
        $nombre = htmlspecialchars($_POST['nombre']);
        $contraseña = $_POST['contraseña'];
        // Guardar en sesión el nombre de usuario y la hora en la que se hizo login
        $_SESSION['usuario'] = $nombre;
        $_SESSION['inicio'] = time();

        // Guardar en cookie (duración: 1 hora)
        setcookie("usuario", $nombre, time() + 3600, "/");

        // Redirigir a la página de bienvenida
        header("Location: bienvenida.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css.css">
    <title>Nexus Enigma 404</title>
</head>
<body>
    <h2>Inicio</h2>
<div id="login">
    <h2>Identifícate</h2>
    <form method="post" action="index.php">
    <div class="fila">
        <label>Usuario:</label>
        <input type="text" name="nombre" required>
    </div>
    <div class="fila">
        <label>Contraseña:</label>
        <input type="password" name="contraseña" required>
    </div>
    <input type="submit" name="enviar" value="Enviar" id="btn-enviar">
</form>
</div>


</body>
</html>