<?php
include("../config/db.php");

$nombre = $_POST['nombre'];
$cantidad = $_POST['cantidad'];
$estado = $_POST['estado'];

$sql = "INSERT INTO herramientas (nombre, cantidad, estado)
        VALUES ('$nombre', '$cantidad', '$estado')";

if ($conn->query($sql)) {
    header("Location: ../modules/herramientas.php");
} else {
    echo "Error al registrar herramienta: " . $conn->error;
}
?>
