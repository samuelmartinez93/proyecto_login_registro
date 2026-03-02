<?php
// Incluimos el archivo de conexión
require_once 'conexion.php';

// Comprobamos si se enviaron los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);

    if (empty($usuario) || empty($contrasena)) {
        echo "Por favor completa todos los campos.";
        exit();
    }

    // Verificar si el usuario ya existe
    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "El nombre de usuario ya está en uso. Por favor elige otro.";
        exit();
    }

    // Cifrar la contraseña
    $hashContrasena = password_hash($contrasena, PASSWORD_DEFAULT);

    // Insertar el nuevo usuario
    $sql = "INSERT INTO usuarios (usuario, correo, contrasena) VALUES (:usuario, :correo, :contrasena)";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':contrasena', $hashContrasena);

    if ($stmt->execute()) {
        echo "¡Registro exitoso! Ahora puedes <a href='login.html'>iniciar sesión</a>.";
    } else {
        echo "Error al registrar el usuario. Inténtalo de nuevo.";
    }
} else {
    echo "Acceso no autorizado 🚫";
}
?>
