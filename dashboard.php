<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Si no está logueado → redirigir
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Obtener imágenes del usuario
$stmt = $pdo->prepare("SELECT * FROM images WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$user_id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crea tu Galería - Mi Galería</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Crea tu Galería</h1>
</header>

<div class="container">

    <p>Bienvenido/a, <strong><?= htmlspecialchars($user_name) ?></strong> |
        <a href="logout.php">Cerrar sesión</a>
    </p>

    <h2>Subir nueva imagen</h2>

    <form action="upload_image.php" method="post" enctype="multipart/form-data">
        <label>Selecciona una imagen</label>
        <input type="file" name="image" accept="image/*" required>

        <label>Descripción (opcional)</label>
        <textarea name="description" rows="3"></textarea>

        <button type="submit">Subir imagen</button>
    </form>

    <h2>Mis imágenes</h2>

    <?php if (empty($images)): ?>
        <p>Aún no has subido imágenes.</p>
    <?php else: ?>
        <div class="gallery">
            <?php foreach ($images as $img): ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($img['file_name']) ?>" alt="imagen">
                    <p><?= htmlspecialchars($img['description'] ?? '') ?></p>

                    <form action="delete_image.php" method="post" 
                          onsubmit="return confirm('¿Eliminar esta imagen?');">
                        <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
