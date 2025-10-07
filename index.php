<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Conexión a DB</title>
</head>
<body>
    <h2>COMPRUEBA LA DB A VER SI ESTA EL USUSARIO</h2>
    <form method="post" action="index.php">
        <label>Login: </label>
        <input type="text" name="username" required>
        <input type="password" name="password" required>
        <input type="submit" name="enviar" value="Entrar">
    </form>

    <?php

    if (isset($_POST['enviar'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $username;
        $password;

        $servidor = "localhost";
        $usuariodb = "root";
        $contrasenadb = "123@";
        $conn = new mysqli($servidor, $usuariodb, $contrasenadb);
        $sql = "SELECT * FROM usuarios WHERE username='$username'";
        $resultado = $conn->query($sql);
        if ($resultado->num_rows > 0) {
            header("Location: paginaprincipal.php");
        } else {
            header("Location: paginamuerte.php");
        }
    }
    ?>
</body>
</html>