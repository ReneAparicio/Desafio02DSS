<?php
// Inicio la sesion para poder leer el ID del usuario logueado
session_start();

// Verifico si el usuario NO tiene sesion activa (si no esta logueado)
if (!isset($_SESSION["usuario_id"])) {
    // Si no esta logueado, lo mando al login
    header("Location: login.php");
    exit();
}

// Traigo la conexion a la base de datos
require_once "config.php";

// Pregunto si el formulario fue enviado (si alguien hizo clic en Comentar)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recogo los datos del formulario
    $foto_id = $_POST["foto_id"];           // ID de la foto (viene del campo hidden)
    $comentario = trim($_POST["comentario"]); // Texto del comentario, limpio espacios
    $usuario_id = $_SESSION["usuario_id"];   // ID del usuario logueado (desde la sesion)
    
    // Verifico que el comentario no este vacio
    if (!empty($comentario)) {
        // Sentencia preparada para insertar el comentario en la base de datos
        $sql = "INSERT INTO comentarios (foto_id, usuario_id, comentario) VALUES (:foto_id, :usuario_id, :comentario)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":foto_id" => $foto_id,
            ":usuario_id" => $usuario_id,
            ":comentario" => $comentario
        ]);
    }
}

// Despues de guardar el comentario (o si no habia comentario), redirijo al dashboard
header("Location: dashboard.php");
exit();
?>