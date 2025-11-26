<?php

$conexion = mysqli_connect("localhost", "root", "", "usuarios");


$consulta = "SELECT id, nombre, edad, observacion, recipe, fecha_registro FROM pacientes";
$resultado = mysqli_query($conexion, $consulta);
?>
