<?php
// Datos de conexion a la base de datos MySQL
$host = "localhost";     // El servidor donde esta MySQL (localhost = mi misma PC)
$dbname = "desafio02";   // Nombre de la base de datos que cree en phpMyAdmin
$username = "root";      // Usuario de MySQL (root es el administrador)
$password = "";          // Contraseña (vacia en XAMPP, en otros servidores puede tener)

// Intento conectar a la base de datos
try {
    // Creo una nueva conexion PDO (PHP Data Objects)
    // mysql:host=... indica que es base de datos MySQL
    // dbname=... indica cual base de datos usar
    // charset=utf8 para que acepte caracteres como la ñ o tildes
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Configuro PDO para que lance excepciones cuando hay un error
    // Asi puedo capturarlos con try-catch en lugar de que se muestren solos
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // Si la conexion falla, muestro este mensaje generico
    // NO uso $e->getMessage() para no mostrar detalles internos de MySQL
    die("Error de conexión - Conecta bien la BD");
}
?>