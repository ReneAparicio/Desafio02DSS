<?php
// Inicio o reanudo la sesion actual
session_start();

// Destruyo TODOS los datos de la sesion (borra el ID de sesion y las variables)
session_destroy();

// Redirijo al usuario a la pagina principal (index)
header("Location: index.php");

// Detengo la ejecucion del script por si acaso
exit();
?>