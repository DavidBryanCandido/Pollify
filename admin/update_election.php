<?php
session_start();

require_once '../includes/db_connection.php';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description2'];
    $start_date = $_POST['start_date'] . ' ' . $_POST['start_time'];
    $end_date = $_POST['end_date'] . ' ' . $_POST['end_time'];
    $status = $_POST['status']; // Get the new status from the form

    // Update the election in the database, including the status field
    $stmt = mysqli_prepare($conn, "UPDATE elections SET title = ?, description = ?, start_date = ?, end_date = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'sssssi', $title, $description, $start_date, $end_date, $status, $id);
    mysqli_stmt_execute($stmt);

    // Check if the update was successful
    $update_success = mysqli_stmt_affected_rows($stmt) > 0;

    // Fetch the election's status to determine if it's active or completed
    $stmt_status = mysqli_prepare($conn, "SELECT status FROM elections WHERE id = ?");
    mysqli_stmt_bind_param($stmt_status, 'i', $id);
    mysqli_stmt_execute($stmt_status);
    $result = mysqli_stmt_get_result($stmt_status);
    $election = mysqli_fetch_assoc($result);
    $context = $election['status']; // Use the status field directly

    // Redirect with appropriate message and context
    if ($update_success) {
        header("Location: admin_dashboard.php?message=success&context=$context");
    } else {
        header("Location: admin_dashboard.php?message=failure&context=$context");
    }
    exit();
}
