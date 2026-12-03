<?php
$host = getenv('MYSQL_HOST') ?: 'db';
$db   = getenv('MYSQL_DATABASE') ?: 'app_db';
$user = getenv('MYSQL_USER') ?: 'app_user';
$pass = getenv('MYSQL_PASSWORD') ?: 'app_password';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<h1>Connexion à MySQL réussie !</h1>";
    echo "<h2>Rony developpeur web !</h2>";
} catch (PDOException $e) {
    http_response_code(500);
    echo "<h1>Erreur de connexion :</h1><p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
