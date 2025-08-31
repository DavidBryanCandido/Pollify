<?php
session_start();
require_once '../includes/db_connection.php';

// Ensure user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    die("You must be logged in to view this page.");
}

// Get party_id from the request or session (whichever applies)
$party_id = $_POST['party_id'] ?? null;
if (!$party_id) {
    die("Party ID is required.");
}

// Fetch requested members for the party
$query = "
    SELECT 
        pr.id AS request_id,
        u.first_name,
        u.last_name,
        u.program,
        pos.position_name,
        pr.status
    FROM 
        party_requests pr
    INNER JOIN 
        users u ON pr.requested_member_id = u.id
    INNER JOIN 
        positions pos ON pr.position_id = pos.id
    WHERE 
        pr.party_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $party_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch results into an array
$requested_party_members = [];
while ($row = $result->fetch_assoc()) {
    $requested_party_members[] = $row;
}
$stmt->close();
