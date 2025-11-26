<?php
session_start();
$conexion = mysqli_connect("localhost", "root", "", "usuarios");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $consulta = "SELECT nombre FROM pacientes WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $consulta);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $nombre = '';
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_assoc($resultado);
        $nombre = $fila['nombre'];
    }
    mysqli_stmt_close($stmt);

    $consulta = "DELETE FROM pacientes WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $consulta);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION['mensaje_eliminacion'] = "✅ Paciente \"$nombre\" con ID $id ha sido eliminado.";
}

mysqli_close($conexion);
header("Location: ../vista/pacientes_medico.php");
exit;
