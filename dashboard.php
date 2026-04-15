<?php
// Inicio la sesion para poder leer las variables guardadas
session_start();

// Verifico si el usuario NO tiene sesion activa (si no esta logueado)
if (!isset($_SESSION["usuario_id"])) {
    // Si no esta logueado, lo mando al login
    header("Location: login.php");
    exit();
}

// Traigo la conexion a la base de datos
require_once "config.php";

// Guardo el ID del usuario logueado en una variable
$usuario_id = $_SESSION["usuario_id"];

// Consulta para traer todas las fotos de la galeria, ordenadas de la mas reciente a la mas vieja
$sql_fotos = "SELECT * FROM galeria_fotos ORDER BY fecha_subida DESC";
$stmt = $pdo->prepare($sql_fotos);
$stmt->execute();
// Guardo todas las fotos en un arreglo
$fotos = $stmt->fetchAll();

// Consulta para contar cuantos comentarios ha hecho el usuario logueado
$sql_total_comentarios = "SELECT COUNT(*) as total FROM comentarios WHERE usuario_id = :id";
$stmt = $pdo->prepare($sql_total_comentarios);
$stmt->execute([":id" => $usuario_id]);
// Guardo el total de comentarios del usuario
$total_comentarios = $stmt->fetch()["total"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Galería de Fotos - El Salvador</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <!-- Barra superior con informacion del usuario -->
        <div class="top-bar">
            <div class="user-info">
                <!-- Muestro el nombre completo guardado en la sesion -->
                <p>Bienvenido, <strong><?php echo $_SESSION["nombre_completo"]; ?></strong></p>
                <!-- Muestro cuantos comentarios ha hecho -->
                <p>Comentarios hechos: <?php echo $total_comentarios; ?></p>
                <!-- Enlace para cerrar sesion -->
                <a href="logout.php" class="logout">Cerrar sesión</a>
            </div>
        </div>

        <!-- Banner principal con imagen de El Salvador -->
        <div class="banner-principal">
            <img src="imagenes/banner.jpg" alt="Bienvenidos a El Salvador" class="banner-imagen">
        </div>

        <!-- Seccion de la galeria de fotos -->
        <div class="galeria">
            <h2>Galería de Fotos</h2>
            <div class="fotos-grid">
                <!-- Recorro cada foto del arreglo $fotos -->
                <?php foreach($fotos as $foto): ?>
                    <div class="foto-card">
                        <!-- Muestro la imagen de la foto -->
                        <img src="<?php echo $foto["imagen_url"]; ?>" alt="<?php echo $foto["titulo"]; ?>">
                        <div class="foto-info">
                            <!-- Muestro el titulo de la foto -->
                            <h3><?php echo $foto["titulo"]; ?></h3>
                            <!-- Muestro la descripcion de la foto -->
                            <p><?php echo $foto["descripcion"]; ?></p>
                            
                            <?php
                            // Consulta para traer los comentarios de esta foto especifica
                            $sql_comentarios_foto = "SELECT c.comentario, c.fecha_comentario, u.nombre_completo 
                                                    FROM comentarios c 
                                                    JOIN usuarios u ON c.usuario_id = u.id 
                                                    WHERE c.foto_id = :foto_id 
                                                    ORDER BY c.fecha_comentario DESC";
                            $stmt_com = $pdo->prepare($sql_comentarios_foto);
                            $stmt_com->execute([":foto_id" => $foto["id"]]);
                            // Guardo todos los comentarios de esta foto
                            $comentarios_foto = $stmt_com->fetchAll();
                            ?>
                            
                            <!-- Seccion de comentarios de esta foto -->
                            <div class="comentarios">
                                <!-- Muestro cuantos comentarios tiene esta foto -->
                                <h4>Comentarios (<?php echo count($comentarios_foto); ?>)</h4>
                                
                                <!-- Recorro cada comentario de esta foto -->
                                <?php foreach($comentarios_foto as $comentario): ?>
                                    <div class="comentario">
                                        <!-- Muestro quien comento -->
                                        <strong><?php echo $comentario["nombre_completo"]; ?></strong>
                                        <!-- Muestro la fecha del comentario -->
                                        <small><?php echo $comentario["fecha_comentario"]; ?></small>
                                        <!-- Muestro el texto del comentario (con htmlspecialchars por seguridad) -->
                                        <p><?php echo htmlspecialchars($comentario["comentario"]); ?></p>
                                    </div>
                                <?php endforeach; ?>
                                
                                <!-- Formulario para escribir un nuevo comentario -->
                                <form action="comentar.php" method="POST" class="form-comentario">
                                    <!-- Campo oculto para saber a que foto pertenece el comentario -->
                                    <input type="hidden" name="foto_id" value="<?php echo $foto["id"]; ?>">
                                    <!-- Textarea para escribir el comentario -->
                                    <textarea name="comentario" placeholder="Escribe tu comentario sobre este lugar..." required></textarea>
                                    <button type="submit">Comentar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>