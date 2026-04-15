<?php
// Inicio la sesion para verificar si el usuario ya esta logueado
session_start();

// Verifico si ya hay una sesion activa (si el usuario ya inicio sesion)
if (isset($_SESSION["usuario_id"])) {
    // Si ya esta logueado, lo mando directamente al dashboard
    // No tiene sentido mostrarle la pagina de bienvenida si ya tiene cuenta activa
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Galería de Fotos - El Salvador</title>
    <link rel="stylesheet" href="style.css">
</head>
<!-- Uso la misma clase login-body para que tenga el fondo con capa oscura -->
<body class="login-body">
    <div class="login-container">
        <!-- login-box hace que se vea como una tarjeta blanca centrada -->
        <div class="container login-box" style="text-align: center;">
            <h1>Galería de Fotos</h1>
            <!-- Mensaje de bienvenida explicando que necesita cuenta para comentar -->
            <p>Comparte tu experiencia sobre los lugares turísticos de El Salvador *Necesitas una cuenta*</p>
            <!-- Botones para que el usuario elija: login o registro -->
            <div class="botones">
                <a href="login.php" class="btn">Iniciar Sesión</a>
                <a href="registro.php" class="btn">Registrarse</a>
            </div>
        </div>
    </div>
</body>
</html>