<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Si no hay sesión → no puede borrar imágenes
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $image_id = (int)($_POST['image_id'] ?? 0);

    // Verificar que la imagen SI le pertenece al usuario
    $stmt = $pdo->prepare("SELECT file_name FROM images WHERE id = ? AND user_id = ?");
    $stmt->execute([$image_id, $user_id]);
    $img = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($img) {
        // Ruta del archivo físico
        $file_path = __DIR__ . '/uploads/' . $img['file_name'];

        // Borrar archivo
        if (is_file($file_path)) {
            unlink($file_path);
        }

        // Eliminar registro de la BD
        $stmt = $pdo->prepare("DELETE FROM images WHERE id = ?");
        $stmt->execute([$image_id]);
    }
}

// Volver al dashboard
header("Location: dashboard.php");
exit;
