<?php
$host = 'localhost'; // o el host donde tengas tu base de datos
$dbname = 'formueva'; // Nombre de la base de datos para conectarse
$username = 'root'; // usuario de la base de datos
$password = '';     // contraseña del usuario de la base de datos

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Establecer el modo de error de PDO a excepción
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Conexión exitosa
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit();
}
?>
