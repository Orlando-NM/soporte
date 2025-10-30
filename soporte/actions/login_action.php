<?php
include('../config/db.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    // Busca usuario
    $query = "SELECT * FROM usuarios WHERE usuario = ? OR correo = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $usuario, $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifica la contraseña
        if (password_verify($clave, $user['password'])) {
            $_SESSION['id_usuario'] = $user['id'];
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['rol'] = $user['rol'];
            header("Location: ../modules/dashboard.php");
            exit();
        } else {
            echo "<script>alert('⚠️ Contraseña incorrecta'); window.location='../index.php';</script>";
        }
    } else {
        echo "<script>alert('⚠️ Correo no registrado'); window.location='../index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
