<?php
// funciones.php
function usuarioLogueado() {
    return isset($_SESSION['usuario_id']);
}

function obtenerUsuarioActual() {
    if (!usuarioLogueado()) return null;

    return [
        'id'   => $_SESSION['usuario_id'],
        'nombre' => $_SESSION['usuario_nombre'],
        'rol'  => $_SESSION['usuario_rol']
    ];
}

function esAdmin() {
    return usuarioLogueado() && $_SESSION['usuario_rol'] === 'admin';
}

function redirigir($ruta) {
    header("Location: $ruta");
    exit;
}
