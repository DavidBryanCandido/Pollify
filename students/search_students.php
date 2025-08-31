<?php
session_start();
require_once '../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search_term = trim(mysqli_real_escape_string($conn, $_POST['search_term']));

    if (empty($search_term)) {
        $_SESSION['error_message'] = "Please enter a search term.";
        header("Location: student_party_request.php");
        exit();
    }

    // Query to find students not already in a party list
    $query = "SELECT id, first_name, last_name, course 
              FROM users 
              WHERE (first_name LIKE ? OR last_name LIKE ? OR student_id LIKE ?) 
              AND role = 'student' 
              AND partylist_id IS NULL"; // Exclude users already in a party
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        $_SESSION['error_message'] = "Database error: " . $conn->error;
        header("Location: student_party_request.php");
        exit();
    }

    $search_param = "%$search_term%";
    $stmt->bind_param('sss', $search_param, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch results
    $students = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (empty($students)) {
        $_SESSION['info_message'] = "No students found matching your search.";
    } else {
        $_SESSION['search_results'] = $students;
    }

    header("Location: student_party_request.php");
    exit();
}
