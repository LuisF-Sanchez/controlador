<?php
$conn = new mysqli('localhost', 'root', '', 'usuarios');
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$id = isset($_POST['q']) ? intval($_POST['q']) : 0;

if ($id > 0) {
    $sql = "SELECT * FROM medico WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conn->query("SELECT * FROM medico");
}

return ['conexion' => $conn, 'resultado' => $resultado];
?>
