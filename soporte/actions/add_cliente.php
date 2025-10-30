<?php
include("../config/db.php");

$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];

$sql = "INSERT INTO clientes (nombre, telefono, correo)
        VALUES ('$nombre', '$telefono', '$correo')";

if ($conn->query($sql)) {
    header("Location: ../modules/clientes.php");
} else {
    echo "Error al registrar cliente: " . $conn->error;
}
?>
