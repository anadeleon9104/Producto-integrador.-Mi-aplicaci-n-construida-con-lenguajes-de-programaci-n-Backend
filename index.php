<?php
require 'config.php';
require 'funciones.php';

if (usuarioLogueado()) {
    redirigir('galeria.php');
} else {
    redirigir('login.php');
}
