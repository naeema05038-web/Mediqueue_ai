<?php
// config/database.php

function db() {
    static $pdo = null;
    
    if ($pdo === null) {
        $envPath = __DIR__ . '/../.env';
        
        if (file_exists($envPath)) {
            $env = parse_ini_file($envPath);
            $host = $env['DB_HOST'] ?? 'localhost';
            $dbname = $env['DB_NAME'] ?? 'mediqueue';
            $user = $env['DB_USER'] ?? 'root';
            $pass = $env['DB_PASS'] ?? '';
        } else {
            $host = 'localhost';
            $dbname = 'mediqueue';
            $user = 'root';
            $pass = '';
        }

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            
            die("Database Connection Error: " . $e->getMessage());
        }
    }
    return $pdo;
}
?>