<?php
include("../config/db.php");

$equipo = $_POST['equipo'];
$problema = $_POST['problema'];
$precio = $_POST['precio'];
$cliente = $_POST['cliente'];
$estado = $_POST['estado'];

$sql = "INSERT INTO mantenimientos (equipo, problema, precio, cliente, estado, fecha)
        VALUES ('$equipo', '$problema', '$precio', '$cliente', '$estado', NOW())";

if ($conn->query($sql)) {
    header("Location: ../modules/mantenimiento.php");
} else {
    echo "Error al registrar: " . $conn->error;
}
?>
