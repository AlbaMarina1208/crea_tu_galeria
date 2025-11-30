<?php
$host = "localhost";
$dbname = "galeria_backend"; // nombre exacto de tu base de datos
$username = "root";          // usuario de XAMPP
$password = "";              // contraseña vacía en XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
