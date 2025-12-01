<?php
require 'config.php';
require 'funciones.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errores[] = "Ingresa correo y contraseña.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            redirigir('galeria.php');
        } else {
            $errores[] = "Datos incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-wrapper">
  <div class="card">
    <header>
      <div class="brand">
        <span class="brand-title">Galería PHP</span>
        <span class="brand-subtitle">Administra tus imágenes desde cualquier dispositivo</span>
      </div>
      <nav>
        <a href="registro.php">Crear cuenta</a>
      </nav>
    </header>

    <h1>Iniciar sesión</h1>
    <p>Ingresa con tu correo y contraseña para acceder a tu galería personal.</p>

    <?php if ($errores): ?>
      <ul class="errores">
        <?php foreach ($errores as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post">
      <label>Email:
        <input type="email" name="email">
      </label>

      <label>Contraseña:
        <input type="password" name="password">
      </label>

      <button type="submit">Entrar</button>
    </form>

    <p class="helper-text">
      ¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a>.
    </p>
  </div>
</div>
</body>
</html>
