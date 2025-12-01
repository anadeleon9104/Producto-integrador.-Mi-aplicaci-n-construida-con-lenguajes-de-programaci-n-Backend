<?php
require 'config.php';
require 'funciones.php';

if (!esAdmin()) {
    die("Acceso denegado");
}

$stmt = $pdo->query("SELECT id, nombre, email, rol, creado_en FROM usuarios ORDER BY creado_en DESC");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-wrapper">
  <div class="card">
    <header>
      <div class="brand">
        <span class="brand-title">Panel de administración</span>
        <span class="brand-subtitle">Gestión de usuarios registrados en la galería.</span>
      </div>
      <nav>
        <a href="galeria.php">Volver a mi galería</a>
        <a href="logout.php">Cerrar sesión</a>
      </nav>
    </header>

    <h2>Usuarios registrados</h2>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Fecha de registro</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($usuarios as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nombre']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= $u['rol'] ?></td>
            <td><?= $u['creado_en'] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>
</body>
</html>
