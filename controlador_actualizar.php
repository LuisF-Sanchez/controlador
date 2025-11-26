<?php
include 'conex_pacientes.php';

$mensaje = "";
$paciente = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && !isset($_POST['id_original'])) {
    $id = intval($_POST['id']);
    $query = "SELECT * FROM pacientes WHERE id = '$id'";
    $resultado = mysqli_query($conexion, $query);
    $paciente = mysqli_fetch_assoc($resultado);

    if (!$paciente) {
        $mensaje = "<p style='color:red;'>Paciente no encontrado.</p>";
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_original'])) {
    $id_original = $_POST['id_original'];
    $id_nuevo = $_POST['id'];
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $observacion = $_POST['observacion'];
    $recipe = $_POST['recipe'];

    $verificar = "SELECT * FROM pacientes WHERE id = '$id_nuevo' AND id != '$id_original'";
    $existe = mysqli_query($conexion, $verificar);

    if (mysqli_num_rows($existe) > 0) {
        $mensaje = "
        <div class='mensaje-error'>
            <p>Ya existe otro paciente con esa cédula.</p>
            <button onclick=\"history.back()\">Volver atrás</button>
        </div>";
    } else {
        $actualizar = "UPDATE pacientes SET 
                        id = '$id_nuevo',
                        nombre = '$nombre',
                        edad = '$edad',
                        observacion = '$observacion',
                        recipe = '$recipe'
                       WHERE id = '$id_original'";
        $resultado = mysqli_query($conexion, $actualizar);

        if ($resultado) {
            $mensaje = "<p style='color:green;'>Paciente actualizado correctamente.</p>";
            $query = "SELECT * FROM pacientes WHERE id = '$id_nuevo'";
            $resultado = mysqli_query($conexion, $query);
            $paciente = mysqli_fetch_assoc($resultado);
        } else {
            $mensaje = "<p style='color:red;'>Error al actualizar el paciente.</p>";
        }
    }
}
?>

