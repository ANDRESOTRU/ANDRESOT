<?php
require_once __DIR__ . '/../db.php';

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$currentUserId = $_SESSION['user_id'];
$db = new DB();

// Get all users except current user
$stmt = $db->query("SELECT id, username FROM users WHERE id != ? ORDER BY username ASC", [$currentUserId]);
$users = $stmt->fetchAll();

echo json_encode(['users' => $users]);
