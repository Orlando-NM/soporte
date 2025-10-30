<?php
include("../config/db.php");

$descripcion = $_POST['descripcion'];
$monto = $_POST['monto'];
$tipo = $_POST['tipo'];

$sql = "INSERT INTO finanzas (descripcion, monto, tipo, fecha)
        VALUES ('$descripcion', '$monto', '$tipo', NOW())";

if ($conn->query($sql)) {
    header("Location: ../modules/finanzas.php");
} else {
    echo "Error al registrar finanza: " . $conn->error;
}
?>
