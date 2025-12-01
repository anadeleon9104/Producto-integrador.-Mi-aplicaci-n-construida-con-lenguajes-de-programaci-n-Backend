<?php
require 'config.php';
require 'funciones.php';

if (!usuarioLogueado()) {
    redirigir('login.php');
}

$usuario = obtenerUsuarioActual();

$stmt = $pdo->prepare("SELECT * FROM imagenes WHERE usuario_id = ? ORDER BY subido_en DESC");
$stmt->execute([$usuario['id']]);
$imagenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi galería</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-wrapper">
  <div class="card">

    <header>
      <div class="brand">
        <span class="brand-title">Galería de <?= htmlspecialchars($usuario['nombre']) ?></span>
        <span class="brand-subtitle">
          Administra tus imágenes.
        </span>
      </div>
      <nav>
        <?php if (esAdmin()): ?>
          <a href="admin_usuarios.php">Panel admin</a>
        <?php endif; ?>
        <a href="logout.php">Cerrar sesión</a>
      </nav>
    </header>

    <div class="section-split">
      <section>
        <h2>Subir nueva imagen</h2>
        <p>Selecciona un archivo de tu dispositivo. Se guardará en tu galería personal.</p>

        <form action="subir_imagen.php" method="post" enctype="multipart/form-data">
          <label>Archivo de imagen:
            <input type="file" name="imagen" accept="image/*" required>
          </label>
          <button type="submit">Subir imagen</button>
        </form>
      </section>

      <section>
        <h2>Mis imágenes</h2>

        <?php if (empty($imagenes)): ?>
          <p style="margin-top:.75rem;">Aún no has subido imágenes. Comienza agregando tu primera foto.</p>
        <?php else: ?>
          <div class="grid-galeria">
            <?php foreach ($imagenes as $img): ?>
              <div class="item">
                <img src="uploads/<?= htmlspecialchars($img['nombre_archivo']) ?>"
                     alt="<?= htmlspecialchars($img['nombre_original']) ?>">
                <p><?= htmlspecialchars($img['nombre_original']) ?></p>
                <a class="btn-eliminar"
                   href="borrar_imagen.php?id=<?= $img['id'] ?>"
                   onclick="return confirm('¿Eliminar esta imagen?');">
                  Eliminar
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>

  </div>
</div>
</body>
</html>
