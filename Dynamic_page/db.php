<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'tiger');     // change if your MySQL password is different
define('DB_NAME', 'create_page');
define('DB_TABLE', 'users');

ini_set('display_errors', 0);
ini_set('log_errors', 1);

function getPDOConnection() {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        error_log("DB CONNECTION FAILED: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Database connection failed.']);
        exit;
    }
}
