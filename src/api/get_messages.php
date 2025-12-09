<?php
require_once __DIR__ . '/../db.php';

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (!isset($_GET['contact_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing contact_id']);
    exit;
}

$currentUserId = $_SESSION['user_id'];
$contactId = (int)$_GET['contact_id'];
$lastId = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;

$db = new DB();

// Get messages between current user and contact, ordered by time
// If last_id is provided, only get messages newer than that (for polling)
$sql = "SELECT m.id, m.sender_id, m.receiver_id, m.message, m.created_at
        FROM messages m
        WHERE ((m.sender_id = ? AND m.receiver_id = ?)
           OR (m.sender_id = ? AND m.receiver_id = ?))
           AND m.id > ?
        ORDER BY m.created_at ASC";

$stmt = $db->query($sql, [$currentUserId, $contactId, $contactId, $currentUserId, $lastId]);
$messages = $stmt->fetchAll();

echo json_encode(['messages' => $messages]);
