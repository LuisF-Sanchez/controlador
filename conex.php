<?php
session_start();
date_default_timezone_set('America/Caracas');

$conn = new mysqli('localhost', 'root', '', 'usuarios');
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

mysqli_query($conn, "SET time_zone = '-04:00'");

$correo = $_POST['correo'];
$clave  = $_POST['clave'];

// Validar administrador
$sql_admin = "SELECT * FROM administrador WHERE correo=? AND clave=? LIMIT 1";
$stmt = $conn->prepare($sql_admin);
$stmt->bind_param("ss", $correo, $clave);
$stmt->execute();
$result_admin = $stmt->get_result();

if ($result_admin->num_rows > 0) {
    $_SESSION['correo'] = $correo;
    $_SESSION['rol'] = "admin";
    header("Location: ../vista/inicio.php");
    exit();
}

// Validar médico
$sql_medico = "SELECT * FROM medico WHERE correo=? AND clave=? LIMIT 1";
$stmt = $conn->prepare($sql_medico);
$stmt->bind_param("ss", $correo, $clave);
$stmt->execute();
$result_medico = $stmt->get_result();

if ($result_medico->num_rows > 0) {
    $medico = $result_medico->fetch_assoc();

    $_SESSION['correo'] = $medico['correo'];
    $_SESSION['rol'] = "medico";
    $_SESSION['id_medico'] = $medico['id'];
    $_SESSION['nombre_medico'] = $medico['nombre'];

    $insert = "INSERT INTO registro_sesiones (id, nombre, inicio) VALUES (?, ?, NOW())";
    $stmt_insert = $conn->prepare($insert);
    $stmt_insert->bind_param("is", $medico['id'], $medico['nombre']);
    $stmt_insert->execute();

    $_SESSION['id_sesion'] = $conn->insert_id;

    header("Location: ../vista/inicio_medico.php");
    exit();
}

$_SESSION['error_login'] = "❌ Correo o contraseña incorrectos.";
header("Location: ../vista/index.php");
exit();

$conn->close();
?>
