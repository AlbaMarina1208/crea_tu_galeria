<?php
require_once __DIR__ . '/config/db.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute(["admin@admin.com"]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($user);
echo "</pre>";

echo "<h3>Resultado del password_verify:</h3>";
var_dump(password_verify("admin123", $user['password_hash']));
