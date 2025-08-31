<?php
session_start();
require_once '../includes/db_connection.php';

if (!$conn) {
    die("Database connection not initialized.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'] ?? null;
    $action = $_POST['action'] ?? null;

    if ($request_id && in_array($action, ['accept', 'reject'])) {
        // Update status based on action
        $new_status = $action === 'accept' ? 'accepted' : 'rejected';

        // Retrieve party_id and requested_member_id for the given request_id
        $sql_get_request = "SELECT party_id, requested_member_id FROM party_requests WHERE id = ?";
        $stmt_get_request = $conn->prepare($sql_get_request);
        $stmt_get_request->bind_param("s", $request_id);
        $stmt_get_request->execute();
        $request_data = $stmt_get_request->get_result()->fetch_assoc();
        $stmt_get_request->close();

        if ($request_data) {
            $party_id = $request_data['party_id'];
            $requested_member_id = $request_data['requested_member_id'];

            // Update the request status
            $sql_update_request = "UPDATE party_requests SET status = ? WHERE id = ?";
            $stmt_update_request = $conn->prepare($sql_update_request);
            $stmt_update_request->bind_param("ss", $new_status, $request_id);

            if ($stmt_update_request->execute()) {
                // If the action is 'accept', update the user's partylist_id
                if ($new_status === 'accepted') {
                    $sql_update_user = "UPDATE users SET partylist_id = ? WHERE id = ?";
                    $stmt_update_user = $conn->prepare($sql_update_user);
                    $stmt_update_user->bind_param("ss", $party_id, $requested_member_id);
                    if ($stmt_update_user->execute()) {
                        $_SESSION['success_message'] = "Request successfully accepted, and user added to the party.";
                    } else {
                        $_SESSION['error_message'] = "Failed to update user's party membership.";
                    }
                    $stmt_update_user->close();
                } else {
                    $_SESSION['success_message'] = "Request successfully rejected.";
                }
            } else {
                $_SESSION['error_message'] = "Failed to update request status.";
            }

            $stmt_update_request->close();
        } else {
            $_SESSION['error_message'] = "Invalid request ID.";
        }
    } else {
        $_SESSION['error_message'] = "Invalid request.";
    }
}

header('Location: student_profile.php');
exit();
