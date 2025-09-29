<?php
session_start();
header('Content-Type: application/json');

require_once 'db.php';

$generic_error = ['success' => false, 'error' => 'Invalid username or password.'];

// Ensure POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

// Get inputs
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo json_encode($generic_error);
    exit;
}

try {
    $pdo = getPDOConnection();

    // Prepare and execute query
    $stmt = $pdo->prepare("SELECT id, username, password FROM " . DB_TABLE . " WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify password
    if ($user && password_verify($password, $user['password'])) {
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['logged_in'] = true;

        echo json_encode(['success' => true, 'redirect' => 'dashboard.php']);
        exit;
    }

    // If login fails
    echo json_encode($generic_error);
} catch (PDOException $e) {
    // Log server error, return generic message to user
    error_log("Login SQL Error: " . $e->getMessage());
    echo json_encode($generic_error);
}
