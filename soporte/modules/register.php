<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar nuevo usuario</title>
  <link rel="stylesheet" href="../public/css/style_new.css">
</head>
<body>
  <div class="login-container">
    <div class="user-icon">
      <svg viewBox="0 0 24 24">
        <path d="M15 4c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zM3 12c0-2.61 1.67-4.83 4-5.65V4.26C3.55 5.15 1 8.27 1 12c0 3.73 2.55 6.85 6 7.74v-2.09c-2.33-.82-4-3.04-4-5.65z"/>
      </svg>
    </div>
    <form action="../actions/register_action.php" method="POST" class="login-form">
      <input type="text" name="usuario" placeholder="Usuario" required autocomplete="off">
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <input type="password" name="password" placeholder="Contraseña" required>
      <select name="rol" required>
        <option value="" disabled selected>Seleccionar rol</option>
        <option value="admin">Administrador</option>
        <option value="tecnico">Técnico</option>
        <option value="asistente">Asistente</option>
      </select>
      <button type="submit" class="login-btn">REGISTRAR</button>
    </form>
    <div class="register-option">
      <a href="../index.php" class="back-link">← Volver al inicio</a>
    </div>
  </div>
</body>
</html>
