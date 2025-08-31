<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'student') {
    header('Location: ../students/auth/student_login.php');
    exit();
}

require_once '../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $party_id = $_POST['party_id'];
    echo $party_id;
    // Check if all members have been accepted
    $sqlCheckStatus = "SELECT COUNT(*) as total, SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as accepted_count 
                       FROM party_requests WHERE party_id = ?";
    $stmt = $conn->prepare($sqlCheckStatus);
    $stmt->bind_param("s", $party_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $total = (int) $result['total'];
    $accepted = (int) $result['accepted_count'];

    if ($total == $accepted && $total > 0) {
        // Update is_finalized in partylist table
        $sqlFinalize = "UPDATE partylist SET is_finalized = true WHERE id = ?";
        $stmt = $conn->prepare($sqlFinalize);
        $stmt->bind_param("s", $party_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Party finalized successfully!";
        } else {
            $_SESSION['error_message'] = "Error finalizing the party: " . $stmt->error;
            error_log("Total: $total, Accepted: $accepted, Party ID: $party_id");
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Cannot finalize the party. Ensure all members are accepted.";
    }

    header("Location: student_party_request.php"); // Redirect back to the party request page
    exit();
}
