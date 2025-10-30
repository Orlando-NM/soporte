<?php include("config/db.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="public/css/style_new.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="user-icon">
            <svg viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
        </div>
        <form action="actions/login_action.php" method="POST" class="login-form">
            <input type="text" name="usuario" placeholder="Usuario o Email" required autocomplete="off">
            <input type="password" name="clave" placeholder="Contraseña" required>
            <div class="remember-me">
                <label>
                    <input type="checkbox"> Recordarme
                </label>
                <a href="#" class="forgot-password">¿Olvidaste?</a>
            </div>
            <button type="submit" class="login-btn">INGRESAR</button>
        </form>
        <div class="register-option">
            <span>¿No tienes cuenta?</span>
            <a href="modules/register.php">Registrarse</a>
        </div>
    </div>
</body>
</html>
