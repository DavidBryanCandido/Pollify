<?php
session_start();
require_once '../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $party_id = $_POST['party_id'] ?? '';
    $requested_member_id = $_POST['requested_member_id'] ?? null;
    $position_id = $_POST['position_name'] ?? null;
    $requester_id = $_SESSION['user_id'] ?? null;

    if (!$party_id || !$requested_member_id || !$position_id || !$requester_id) {
        die("All fields are required. Debug Info: party_id=$party_id, requested_member_id=$requested_member_id, position_id=$position_id, requester_id=$requester_id");
    }

    // Validate Party ID
    $check_party_query = "SELECT id FROM partylist WHERE id = ?";
    $stmt = $conn->prepare($check_party_query);
    $stmt->bind_param('s', $party_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        die("Invalid Party ID.");
    }

    // Validate Position ID
    $position_query = "SELECT id FROM positions WHERE id = ?";
    $stmt = $conn->prepare($position_query);
    $stmt->bind_param('s', $position_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        $_SESSION['error_message'] = "Invalid position selected.";
        header("Location: student_party_request.php");
        exit();
    }

    // Insert the request
    $insert_query = "
        INSERT INTO party_requests (id, party_id, requester_id, requested_member_id, position_id, status)
        VALUES (UUID(), ?, ?, ?, ?, 'pending')
    ";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param('ssss', $party_id, $requester_id, $requested_member_id, $position_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Request sent successfully!";
        header("Location: student_party_request.php");
        exit();
    } else {
        error_log("Error sending request: " . $conn->error, 3, "../logs/errors.log");
        die("An error occurred. Please try again later.");
    }
}
