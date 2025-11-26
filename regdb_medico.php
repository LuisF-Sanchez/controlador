<?php
session_start();
$conex = mysqli_connect("localhost", "root", "", "usuarios");

if (isset($_POST['registra'])) {
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';

    if ($id !== '') {
        $check = "SELECT id FROM pacientes WHERE id = '$id' LIMIT 1";
        $res_check = mysqli_query($conex, $check);

        if (mysqli_num_rows($res_check) > 0) {
            // Caso 1: La cédula ya existe (sin importar los demás campos)
            $_SESSION['mensaje'] = "<h3 class='bad'>⚠️ El paciente con cédula $id ya existe.</h3>";
            header("Location: ../vista/registrar_medico.php");
            exit();
        }
    }

    if (empty($_POST['id']) || empty($_POST['nombre']) || empty($_POST['edad']) ||
        empty($_POST['recipe']) || empty($_POST['observacion'])) {
        
        $_SESSION['mensaje'] = "<h3 class='bad'>⚠️ Por favor complete los campos.</h3>";
        header("Location: ../vista/registrar_medico.php");
        exit();
    }

    $id = trim($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $edad = trim($_POST['edad']);
    $recipe = trim($_POST['recipe']);
    $observacion = trim($_POST['observacion']);
    $fecha = date('Y-m-d');

    $consulta = "INSERT INTO pacientes(id, nombre, edad, recipe, observacion, fecha_registro) 
                 VALUES ('$id','$nombre','$edad','$recipe','$observacion','$fecha')";
    $resultado = mysqli_query($conex, $consulta);

    if ($resultado) {
        $_SESSION['mensaje'] = "<h3 class='ok'>✅ ¡Paciente registrado el " . date('d/m/Y', strtotime($fecha)) . "!</h3>";
    } else {
        $_SESSION['mensaje'] = "<h3 class='bad'>❌ ¡Ups, ha ocurrido un error al registrar!</h3>";
    }
}

header("Location: ../vista/registrar_medico.php");
exit();
