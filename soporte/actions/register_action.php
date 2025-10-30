<?php
include('../config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    // Verificar si ya existe ese correo
    $query_check = "SELECT * FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($query_check);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('⚠️ Este correo ya está registrado'); window.location='../index.php';</script>";
        exit();
    }

    // Insertar nuevo usuario
    $query_insert = "INSERT INTO usuarios (usuario, correo, password, rol) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query_insert);
    $stmt->bind_param("ssss", $usuario, $correo, $password, $rol);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Usuario registrado correctamente'); window.location='../index.php';</script>";
    } else {
        echo "<script>alert('❌ Error al registrar usuario'); window.location='../index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
