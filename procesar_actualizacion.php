<?php
include '../controlador/conex_pacientes.php';

$id_original = $_POST['id_original'];
$id_nuevo = $_POST['id'];
$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$observacion = $_POST['observacion'];
$recipe = $_POST['recipe'];

$query = "UPDATE pacientes SET 
            id = '$id_nuevo',
            nombre = '$nombre',
            edad = '$edad',
            observacion = '$observacion',
            recipe = '$recipe'
          WHERE id = '$id_original'";

$resultado = mysqli_query($conexion, $query);

if ($resultado) {
    echo "<p style='color:green;'>Paciente actualizado correctamente.</p>";
    echo "<a href='pacientes.php'>Volver a la lista</a>";
} else {
    echo "<p style='color:red;'>Error al actualizar el paciente.</p>";
}
?>
