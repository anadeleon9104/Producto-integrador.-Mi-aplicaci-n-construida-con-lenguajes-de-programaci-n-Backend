<?php
require 'config.php';
require 'funciones.php';

if (!usuarioLogueado()) {
    redirigir('login.php');
}

$usuario = obtenerUsuarioActual();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagen'])) {

    $file = $_FILES['imagen'];

    if ($file['error'] === UPLOAD_ERR_OK) {

        $tmp = $file['tmp_name'];
        $nombre_original = $file['name'];
        $extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));

        $permitidas = ['jpg','jpeg','png','gif','webp'];

        if (!in_array($extension, $permitidas)) {
            die("Formato no permitido");
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            die("Archivo muy grande");
        }

        $nuevo_nombre = uniqid('img_') . "." . $extension;
        $destino = 'uploads/' . $nuevo_nombre;

        if (move_uploaded_file($tmp, $destino)) {
            $stmt = $pdo->prepare("INSERT INTO imagenes (usuario_id, nombre_archivo, nombre_original) VALUES (?, ?, ?)");
            $stmt->execute([$usuario['id'], $nuevo_nombre, $nombre_original]);
        }
    }
}

redirigir('galeria.php');
