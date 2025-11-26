<?php
session_start();

// Establecer zona horaria en PHP
date_default_timezone_set('America/Caracas');

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "usuarios");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Configurar zona horaria en MySQL (solo si tus DATETIME se guardan en UTC)
$conexion->query("SET time_zone = '-04:00'");

// Registrar hora de cierre si hay sesión activa
if (isset($_SESSION['id_sesion']) && is_numeric($_SESSION['id_sesion'])) {
    // Usar DateTime con zona fija para evitar desfases
    $zona = new DateTimeZone('America/Caracas');
    $cierre = new DateTimeImmutable('now', $zona);
    $cierre_formateado = $cierre->format('Y-m-d H:i:s');

    $update = "UPDATE registro_sesiones SET cierre = ? WHERE id_sesion = ?";
    $stmt = $conexion->prepare($update);
    $stmt->bind_param("si", $cierre_formateado, $_SESSION['id_sesion']);
    $stmt->execute();
    $stmt->close();
}

// Cerrar conexión y destruir sesión
$conexion->close();
session_destroy();
header("Location: ../vista/index.php");
exit();
?>
