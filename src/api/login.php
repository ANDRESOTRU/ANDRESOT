<?php
require_once __DIR__ . '/../db.php';

header('Content-Type: application/json');

// Start session to manage login state
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['username']) || !isset($data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing username or password']);
    exit;
}

$username = trim($data['username']);
$password = $data['password'];

$db = new DB();

$stmt = $db->query("SELECT id, username, password FROM users WHERE username = ?", [$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    echo json_encode(['success' => true, 'user' => [
        'id' => $user['id'],
        'username' => $user['username']
    ]]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
}
