<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../includes/db_connection.php';

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Validate input
    if (empty($_POST['email']) || empty($_POST['password'])) {
        throw new Exception('Email and password are required');
    }

    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']) ? true : false;

    // Initialize database connection
    $database = new Database();
    $conn = $database->connect();

    // Check if user exists and is an admin
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user || !password_verify($password, $user['hashed_password'])) {
        throw new Exception('Invalid email or password');
    }

    // Check if account is active
    if ($user['status'] !== 'active') {
        throw new Exception('Your account is inactive. Please contact the system administrator.');
    }

    // Set session variables
    $_SESSION['logged_in'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['name'] = $user['first_name'] . ' ' . $user['last_name'];

    // Handle remember me functionality
    if ($remember_me) {
        $token = bin2hex(random_bytes(32));
        $updateStmt = $conn->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
        $updateStmt->bind_param('ss', $token, $user['id']);
        $updateStmt->execute();

        // Set cookie for 30 days
        setcookie('remember_token', $token, time() + (86400 * 30), '/');
    }

    // Redirect to the admin dashboard
    header('Location: ../admin_dashboard.php');
    exit;
} catch (Exception $e) {
    // Redirect to login page with error message
    header('Location: admin_login.php?error=' . urlencode($e->getMessage()));
    exit;
} finally {
    if (isset($database)) {
        $database->disconnect();
    }
}
