<?php
require 'config.php';
require 'funciones.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($nombre === '' || $email === '' || $password === '' || $password2 === '') {
        $errores[] = "Todos los campos son obligatorios.";
    }

    if ($password !== $password2) {
        $errores[] = "Las contraseñas no coinciden.";
    }

    if (empty($errores)) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errores[] = "El correo ya está registrado.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $email, $hash]);
            redirigir('login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-wrapper">
  <div class="card">
    <header>
      <div class="brand">
        <span class="brand-title">Galería PHP</span>
        <span class="brand-subtitle">Crea tu cuenta y comienza a subir tus fotos</span>
      </div>
      <nav>
        <a href="login.php">Iniciar sesión</a>
      </nav>
    </header>

    <h1>Crear cuenta</h1>
    <p>Completa los siguientes datos para registrar tu usuario.</p>

    <?php if ($errores): ?>
      <ul class="errores">
        <?php foreach ($errores as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post">
      <label>Nombre:
        <input type="text" name="nombre">
      </label>

      <label>Email:
        <input type="email" name="email">
      </label>

      <label>Contraseña:
        <input type="password" name="password">
      </label>

      <label>Repite la contraseña:
        <input type="password" name="password2">
      </label>

      <button type="submit">Registrarme</button>
    </form>

    <p class="helper-text">
      ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>.
    </p>
  </div>
</div>
</body>
</html>
