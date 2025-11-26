<?php
$conexion = mysqli_connect("localhost", "root", "", "usuarios");
$mensaje = '';
$medico = null;

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Si viene desde el botón de actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_original'])) {
    $id_original = intval($_POST['id_original']);
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $clave = trim($_POST['clave']);
    $edad = intval($_POST['edad']);

    // Verificar si el nuevo ID ya existe en otro registro
    $consulta_id = "SELECT id FROM medico WHERE id = ? AND id != ?";
    $stmt_id = mysqli_prepare($conexion, $consulta_id);
    mysqli_stmt_bind_param($stmt_id, "ii", $id, $id_original);
    mysqli_stmt_execute($stmt_id);
    $resultado_id = mysqli_stmt_get_result($stmt_id);
    $id_duplicado = mysqli_num_rows($resultado_id) > 0;
    mysqli_stmt_close($stmt_id);

    // Verificar si el nuevo correo ya existe en otro registro
    $consulta_correo = "SELECT correo FROM medico WHERE correo = ? AND id != ?";
    $stmt_correo = mysqli_prepare($conexion, $consulta_correo);
    mysqli_stmt_bind_param($stmt_correo, "si", $correo, $id_original);
    mysqli_stmt_execute($stmt_correo);
    $resultado_correo = mysqli_stmt_get_result($stmt_correo);
    $correo_duplicado = mysqli_num_rows($resultado_correo) > 0;
    mysqli_stmt_close($stmt_correo);

    if ($id_duplicado || $correo_duplicado) {
        $mensaje = "<h3 class='bad'>❌ Cédula ya existente o correo ya existente.</h3>";
    } else {
        // Proceder con la actualización
        $consulta = "UPDATE medico SET id = ?, nombre = ?, correo = ?, clave = ?, edad = ? WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $consulta);
        mysqli_stmt_bind_param($stmt, "isssii", $id, $nombre, $correo, $clave, $edad, $id_original);
        $resultado = mysqli_stmt_execute($stmt);

        if ($resultado) {
            $mensaje = "<h3 class='ok'>✅ ¡Datos del médico actualizados correctamente!</h3>";

            // Recargar datos actualizados
            $consulta = "SELECT * FROM medico WHERE id = ?";
            $stmt = mysqli_prepare($conexion, $consulta);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);

            if ($resultado && mysqli_num_rows($resultado) > 0) {
                $medico = mysqli_fetch_assoc($resultado);
            }
        } else {
            $mensaje = "<h3 class='bad'>❌ Error al actualizar los datos.</h3>";
        }

        mysqli_stmt_close($stmt);
    }
}

// Si viene desde resultado_medico.php con un ID
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && !isset($_POST['id_original'])) {
    $id = intval($_POST['id']);
    $consulta = "SELECT * FROM medico WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $consulta);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $medico = mysqli_fetch_assoc($resultado);
    } else {
        $mensaje = "<h3 class='bad'>⚠️ No se encontró ningún médico con ese ID.</h3>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conexion);
?>
