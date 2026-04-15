<?php
// Traigo la conexion a la base de datos
require_once "config.php";

// Variables para mostrar mensajes al usuario
$error = "";   // Guarda mensajes de error
$exito = "";   // Guarda mensaje de exito

// Pregunto si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpio espacios y guardo lo que el usuario escribio
    $nombre_completo = trim($_POST["nombre_completo"]);
    $email = trim($_POST["email"]);
    $contrasena = trim($_POST["contrasena"]);
    $confirmar_contrasena = trim($_POST["confirmar_contrasena"]);
    
    // Primera validacion: que las dos contraseñas sean iguales
    if ($contrasena != $confirmar_contrasena) {
        $error = "Las contraseñas no coinciden";
    } else {
        // Encripto la contraseña antes de guardarla (nunca en texto plano)
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        
        // Intento guardar en la base de datos
        try {
            // Sentencia preparada para insertar un nuevo usuario
            $sql = "INSERT INTO usuarios (nombre_completo, email, contrasena) VALUES (:nombre, :email, :pass)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":nombre" => $nombre_completo,
                ":email" => $email,
                ":pass" => $contrasena_hash
            ]);
            // Si todo salio bien, muestro mensaje de exito
            $exito = "Registro exitoso. Ya puedes iniciar sesión";
        } catch(PDOException $e) {
            // Si el correo ya existe (porque es UNIQUE en la BD), muestro este error
            $error = "El correo ya está registrado";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Galería de Fotos</title>
    <link rel="stylesheet" href="style.css">
</head>
<!-- Uso la misma clase del login para que tenga el mismo fondo con capa oscura -->
<body class="login-body">
    <div class="login-container">
        <div class="container login-box">
            <form method="POST" action="">
                <h2>Registro de Usuario</h2>
                
                <!-- Muestro error si existe -->
                <?php if($error): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endif; ?>
                
                <!-- Muestro mensaje de exito si existe -->
                <?php if($exito): ?>
                    <p class="exito"><?php echo $exito; ?></p>
                <?php endif; ?>
                
                <!-- Campos del formulario -->
                <input type="text" name="nombre_completo" placeholder="Nombre completo" required>
                <input type="email" name="email" placeholder="Correo electrónico" required>
                <input type="password" name="contrasena" placeholder="Contraseña" required>
                <input type="password" name="confirmar_contrasena" placeholder="Confirmar contraseña" required>
                <button type="submit">Registrarse</button>
                
                <!-- Enlace para ir al login si ya tiene cuenta -->
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
            </form>
        </div>
    </div>
</body>
</html>