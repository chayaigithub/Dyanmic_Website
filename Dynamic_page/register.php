<?php
session_start();
header('Content-Type: application/json');

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo json_encode(['success' => false, 'error' => 'Username and password are required.']);
    exit;
}

try {
    $pdo = getPDOConnection();

    // Check if username already exists
    $stmt = $pdo->prepare("SELECT id FROM " . DB_TABLE . " WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Username already taken.']);
        exit;
    }

    // Hash the password and insert
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare("INSERT INTO " . DB_TABLE . " (username, password) VALUES (:username, :password)");
    $insert->execute([':username' => $username, ':password' => $passwordHash]);

    // Retrieve inserted id
    $userId = $pdo->lastInsertId();

    // Set session (log the user in)
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['logged_in'] = true;

    echo json_encode([
        'success' => true,
        'message' => 'Registration successful. Redirecting...',
        'redirect' => 'dashboard.php'
    ]);
    exit;

} catch (PDOException $e) {
    error_log("Register SQL Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Registration failed.']);
    exit;
}
