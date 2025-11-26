<?php
$conexion = mysqli_connect("localhost", "root", "", "usuarios");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

$fecha_inicio = $_GET['fecha_inicio'] ?? null;
$fecha_fin = $_GET['fecha_fin'] ?? null;

// Validar y corregir el orden si está invertido
if ($fecha_inicio && $fecha_fin) {
    if ($fecha_inicio > $fecha_fin) {
        // Intercambiar fechas si están en orden inverso
        $temp = $fecha_inicio;
        $fecha_inicio = $fecha_fin;
        $fecha_fin = $temp;
    }

    $consulta = "SELECT id, nombre, inicio, cierre 
                 FROM registro_sesiones 
                 WHERE DATE(inicio) BETWEEN '$fecha_inicio' AND '$fecha_fin'
                 ORDER BY inicio DESC";
} else {
    $consulta = "SELECT id, nombre, inicio, cierre 
                 FROM registro_sesiones 
                 ORDER BY inicio DESC";
}

$resultado = mysqli_query($conexion, $consulta);

return [
    'conexion' => $conexion,
    'resultado' => $resultado
];
