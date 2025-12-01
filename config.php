<?php
// config.php
session_start();

$host = "localhost";
$dbname = "galeria_php";
$user = "root";
$pass = ""; // ajusta según tu entorno

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
