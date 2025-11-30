<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Solo el administrador puede entrar aquí
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Obtener lista de usuarios con cantidad de imágenes
$sql = "
    SELECT u.id, u.name, u.email, u.role, u.created_at,
           COUNT(i.id) AS total_images
    FROM users u
    LEFT JOIN images i ON u.id = i.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crea tu Galería - Panel de Administración</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Crea tu Galería – Administrador</h1>
</header>

<div class="container">

    <p>Administrador: <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> |
        <a href="logout.php">Cerrar sesión</a>
    </p>

    <h2>Usuarios registrados</h2>

    <table border="1" width="100%" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo electrónico</th>
            <th>Rol</th>
            <th>Total imágenes</th>
        </tr>

        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['role'] ?></td>
                <td><?= $u['total_images'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>
