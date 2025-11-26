<?php
session_start();
$conex = mysqli_connect("localhost", "root", "", "usuarios");

if (isset($_POST['registrar'])) {
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $clave = isset($_POST['clave']) ? trim($_POST['clave']) : '';
    $edad = isset($_POST['edad']) ? trim($_POST['edad']) : '';

    if ($id !== '') {
        $check_id = "SELECT id FROM medico WHERE id = '$id' LIMIT 1";
        $res_id = mysqli_query($conex, $check_id);

        if (mysqli_num_rows($res_id) > 0) {
            $_SESSION['mensaje'] = "<h3 class='bad'>⚠️ El médico con ID $id ya existe.</h3>";
            header("Location: ../vista/reg_medico.php");
            exit();
        }
    }

    if (empty($id) || empty($nombre) || empty($correo) || empty($clave) || empty($edad)) {
        $_SESSION['mensaje'] = "<h3 class='bad'>⚠️ Por favor complete los campos.</h3>";
        header("Location: ../vista/reg_medico.php");
        exit();
    }

    $check_correo = "SELECT correo FROM medico WHERE correo = '$correo' LIMIT 1";
    $res_correo = mysqli_query($conex, $check_correo);

    if (mysqli_num_rows($res_correo) > 0) {
        $_SESSION['mensaje'] = "<h3 class='bad'>⚠️ El correo $correo ya está registrado.</h3>";
    } else {

        $consulta = "INSERT INTO medico(id, nombre, correo, clave, edad) 
                     VALUES ('$id','$nombre','$correo','$clave','$edad')";
        $resultado = mysqli_query($conex, $consulta);

        if ($resultado) {
            $_SESSION['mensaje'] = "<h3 class='ok'>✅ ¡Médico registrado correctamente!</h3>";
        } else {
            $_SESSION['mensaje'] = "<h3 class='bad'>❌ ¡Ups, ocurrió un error al registrar!</h3>";
        }
    }
}

header("Location: ../vista/reg_medico.php");
exit();
?>
