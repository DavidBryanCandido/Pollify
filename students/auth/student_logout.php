<?php
session_start();

// Include database connection
require_once '../../includes/db_connection.php';

try {
    // Initialize database connection
    $database = new Database();
    $conn = $database->connect();

    // Get the user's ID from the session
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];

        // Clear the remember_token in the database
        $stmt = $conn->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
        $stmt->bind_param('s', $user_id);
        if (!$stmt->execute()) {
            error_log('Database error: ' . $stmt->error);
        }
    } else {
        error_log('No user_id found in session.');
    }
} catch (Exception $e) {
    error_log('Error clearing remember_token: ' . $e->getMessage());
} finally {
    if (isset($database)) {
        $database->disconnect();
    }
}

// Clear all session variables
$_SESSION = [];

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
    error_log('Session cookie destroyed.');
}

// Clear remember me cookie if it exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
    error_log('Remember token cookie cleared.');
} else {
    error_log('No remember token cookie found.');
}

// Destroy the session
session_destroy();
error_log('Session destroyed.');

// Redirect to admin login page
header('Location: /pollify/students/auth/student_login.php');
exit;
