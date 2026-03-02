<?php
// Incluimos el archivo de conexión
require_once 'conexion.php';

// Iniciar la sesión
session_start();

// Comprobamos si se enviaron los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']);

    if (empty($usuario) || empty($contrasena)) {
        echo "Por favor completa todos los campos.";
        exit();
    }

    // Buscamos el usuario en la base de datos
    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();

    $usuarioData = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar la contraseña
    if ($usuarioData && password_verify($contrasena, $usuarioData['contrasena'])) {
        // Regenerar ID de sesión y guardar datos
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuarioData['usuario'];
        // Redirigir al login
        header('Location: login.html');
        exit();
    } else {
        echo "Usuario o contraseña incorrectos.";
    }
} else {
    echo "Acceso no autorizado.";
}
?>
