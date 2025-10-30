<?php
include("../config/db.php");

$nombre = $_POST['nombre'];
$especialidad = $_POST['especialidad'];
$telefono = $_POST['telefono'];

$sql = "INSERT INTO tecnicos (nombre, especialidad, telefono)
        VALUES ('$nombre', '$especialidad', '$telefono')";

if ($conn->query($sql)) {
    header("Location: ../modules/tecnicos.php");
} else {
    echo "Error al registrar técnico: " . $conn->error;
}
?>
