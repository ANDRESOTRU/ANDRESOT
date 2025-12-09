<?php
require_once __DIR__ . '/../db.php';

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['receiver_id']) || !isset($data['message'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing receiver_id or message']);
    exit;
}

$senderId = $_SESSION['user_id'];
$receiverId = (int)$data['receiver_id'];
$message = trim($data['message']);

if (empty($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'Message cannot be empty']);
    exit;
}

$db = new DB();

// Verify receiver exists
$stmt = $db->query("SELECT id FROM users WHERE id = ?", [$receiverId]);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(['error' => 'Receiver not found']);
    exit;
}

try {
    $db->query("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)",
        [$senderId, $receiverId, $message]);

    echo json_encode(['success' => true, 'message' => 'Message sent']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to send message']);
}
