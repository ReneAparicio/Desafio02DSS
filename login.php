<?php
// Inicio la sesion para poder guardar datos del usuario entre paginas
session_start();
// Traigo la conexion a la base de datos
require_once "config.php";

// Variable para guardar mensajes de error
$error = "";

// Pregunto si el formulario fue enviado (si alguien hizo clic en Ingresar)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpio espacios en blanco y guardo lo que el usuario escribio
    $email = trim($_POST["email"]);
    $contrasena = trim($_POST["contrasena"]);
    
    // Busco en la base de datos si existe un usuario con ese correo
    $sql = "SELECT id, nombre_completo, contrasena FROM usuarios WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":email" => $email]);
    // Traigo los datos del usuario encontrado
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Verifico si encontre el usuario y si la contraseña escrita coincide con la encriptada
    if ($usuario && password_verify($contrasena, $usuario["contrasena"])) {
        // Guardo en la sesion el ID y el nombre completo para usarlos en otras paginas
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["nombre_completo"] = $usuario["nombre_completo"];
        // Redirijo al panel principal
        header("Location: dashboard.php");
        exit();
    } else {
        // Si el correo o contraseña son incorrectos, muestro este mensaje
        $error = "Correo o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Galería de Fotos</title>
    <link rel="stylesheet" href="style.css">
</head>
<!-- La clase login-body es para poner la imagen de fondo con capa oscura -->
<body class="login-body">
    <div class="login-container">
        <!-- login-box es para que el formulario se vea como tarjeta blanca -->
        <div class="container login-box">
            <!-- El formulario se envia a la misma pagina (action vacio) -->
            <form method="POST" action="">
                <h2>Iniciar Sesión</h2>
                <!-- Muestro el mensaje de error si existe -->
                <?php if($error): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endif; ?>
                <!-- Campos del formulario -->
                <input type="email" name="email" placeholder="Correo electrónico" required>
                <input type="password" name="contrasena" placeholder="Contraseña" required>
                <button type="submit">Ingresar</button>
                <!-- Enlace para ir al registro si no tiene cuenta -->
                <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
            </form>
        </div>
    </div>
</body>
</html>