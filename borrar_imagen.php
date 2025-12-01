<?php
require 'config.php';
require 'funciones.php';

if (!usuarioLogueado()) {
    redirigir('login.php');
}

$usuario = obtenerUsuarioActual();

$id = $_GET['id'] ?? null;

if (!$id) redirigir('galeria.php');

$stmt = $pdo->prepare("SELECT * FROM imagenes WHERE id = ?");
$stmt->execute([$id]);
$img = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$img) {
    redirigir('galeria.php');
}

if ($img['usuario_id'] != $usuario['id'] && !esAdmin()) {
    die("No tienes permiso");
}

$ruta = 'uploads/' . $img['nombre_archivo'];
if (file_exists($ruta)) {
    unlink($ruta);
}

$stmt = $pdo->prepare("DELETE FROM imagenes WHERE id = ?");
$stmt->execute([$id]);

redirigir('galeria.php');
