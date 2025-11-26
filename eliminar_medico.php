<?php
session_start();
$conex = mysqli_connect("localhost", "root", "", "usuarios");

if (!$conex) {
    die("Conexión fallida: " . mysqli_connect_error());
}

if (isset($_POST['id'])) {
    $id = intval($_POST['id']); 

    
    $check = "SELECT * FROM medico WHERE id = '$id' LIMIT 1";
    $res_check = mysqli_query($conex, $check);

    if (mysqli_num_rows($res_check) > 0) {
        
        $delete = "DELETE FROM medico WHERE id = '$id'";
        $resultado = mysqli_query($conex, $delete);

        if ($resultado) {
            $_SESSION['mensaje'] = "<h3 class='ok'>✅ ¡Médico con ID $id eliminado correctamente!</h3>";
        } else {
            $_SESSION['mensaje'] = "<h3 class='bad'>❌ Error al intentar eliminar al médico.</h3>";
        }
    } else {
        $_SESSION['mensaje'] = "<h3 class='bad'>⚠️ No se encontró ningún médico con ID $id.</h3>";
    }
} else {
    $_SESSION['mensaje'] = "<h3 class='bad'>⚠️ No se recibió ningún ID válido.</h3>";
}

header("Location: ../vista/medicos.php");
exit();
?>
