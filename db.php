<?php
// بيانات الاتصال المحلية الافتراضية في XAMPP.
$host = 'localhost';
$database = 'jameity_found';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $error) {
    $pdo = null;
}

// تهريب النص قبل عرضه داخل HTML لمنع تفسيره كوسوم.
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
