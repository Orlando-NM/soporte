<?php
include("../config/db.php");

$id = $_POST['id'];
$estado = $_POST['estado'];

$sql = "UPDATE mantenimientos SET estado='$estado' WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: ../modules/mantenimiento.php");
} else {
    echo "Error al actualizar: " . $conn->error;
}
?>
