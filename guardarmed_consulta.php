<?php
session_start();
$conex = mysqli_connect("localhost", "root", "", "usuarios");

$id_paciente = $_POST['id_paciente'];
$observacion = $_POST['observacion'];
$recipe = $_POST['recipe'];
$fecha = $_POST['fecha'];

$buscar = "SELECT nombre, edad FROM pacientes WHERE id = '$id_paciente'";
$res = mysqli_query($conex, $buscar);
$datos = mysqli_fetch_assoc($res);

$nombre = $datos['nombre'];
$edad = $datos['edad'];

$insertar = "INSERT INTO consultas(id_paciente, nombre, edad, observacion, recipe, fecha)
             VALUES ('$id_paciente', '$nombre', '$edad', '$observacion', '$recipe', '$fecha')";

if (mysqli_query($conex, $insertar)) {
    $_SESSION['mensaje'] = "✅ Consulta registrada correctamente.";
} else {
    $_SESSION['mensaje'] = "❌ Error al registrar la consulta.";
}

header("Location: ../vista/nuevamed_consulta.php");
exit();
