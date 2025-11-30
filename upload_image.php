<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Si no está logueado, no puede subir imágenes
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {

    $description = trim($_POST['description'] ?? '');
    $file = $_FILES['image'];

    // Validar errores del archivo
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("Error al subir archivo.");
    }

    // Validar formato permitido
    $allowed = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed)) {
        die("Formato no permitido. Solo JPG, PNG o GIF.");
    }

    // Crear nombre único para evitar conflictos
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = uniqid('img_') . '.' . $ext;

    // Mover archivo a la carpeta uploads
    $destino = __DIR__ . '/uploads/' . $newName;

    if (move_uploaded_file($file['tmp_name'], $destino)) {

        // Registrar en la base de datos
        $stmt = $pdo->prepare("
            INSERT INTO images (user_id, file_name, original_name, description)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $newName, $file['name'], $description]);

    } else {
        die("No se pudo guardar el archivo.");
    }
}

// Regresar al dashboard del usuario
header("Location: dashboard.php");
exit;
