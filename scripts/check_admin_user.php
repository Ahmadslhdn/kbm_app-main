<?php
$host = '127.0.0.1';
$db = 'kbm_app';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->prepare('SELECT id, username, email, role, password FROM users WHERE username = ? LIMIT 1');
    $stmt->execute(['admin']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        echo "Found admin user:\n";
        echo "id: {$user['id']}\n";
        echo "username: {$user['username']}\n";
        echo "email: {$user['email']}\n";
        echo "role: {$user['role']}\n";
        echo "password hash: {$user['password']}\n";
    } else {
        echo "No admin user found.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
