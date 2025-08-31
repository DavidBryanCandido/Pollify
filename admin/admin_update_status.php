<?php
require_once '../includes/db_connection.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'], $data['status'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit;
}

$id = intval($data['id']);
$status = in_array($data['status'], ['active', 'inactive']) ? $data['status'] : 'active';

$db = new Database();
try {
    $conn = $db->connect();
    $query = "UPDATE users SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $status, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error']);
    }
    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
