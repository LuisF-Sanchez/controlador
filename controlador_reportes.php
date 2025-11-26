<?php
date_default_timezone_set('America/Caracas');

$conexion = mysqli_connect("localhost", "root", "", "usuarios");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_query($conexion, "SET time_zone = '-04:00'");

$consulta = "SELECT id, nombre, inicio, cierre FROM registro_sesiones ORDER BY inicio DESC";
$resultado = mysqli_query($conexion, $consulta);

$sesiones = [];

while ($fila = mysqli_fetch_assoc($resultado)) {
    $inicio = new DateTime($fila['inicio']);
    $cierre = $fila['cierre'] ? new DateTime($fila['cierre']) : null;

    $sesiones[] = [
        'id' => $fila['id'],
        'nombre' => $fila['nombre'],
        'inicio' => $inicio->format('d/m/Y h:i:s A'),
        'cierre' => $cierre ? $cierre->format('d/m/Y h:i:s A') : '—',
        'duracion' => $cierre ? $inicio->diff($cierre)->format('%H:%I:%S') : '—'
    ];
}

mysqli_close($conexion);

// Pasar datos a la vista
require_once '../vista/reportes.php';
