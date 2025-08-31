<?php
session_start();

require_once '../../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize input
    $student_id = trim(mysqli_real_escape_string($conn, $_POST['student_id']));
    $password = trim($_POST['password']);
    $remember_me = isset($_POST['remember_me']) ? true : false;

    // Query the database for the user
    $query = "SELECT * FROM users WHERE student_id = '$student_id' AND role = 'student'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['hashed_password'])) {
            // Set session variables
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['status'] = $user['status'];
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

            // Redirect based on status
            if ($user['status'] === 'active') {
                header('Location: ../student_dashboard.php');
            } else {
                header('Location: student_login.php?error=Account inactive.');
            }
            exit();
        } else {
            header('Location: student_login.php?error=Incorrect password.');
            exit();
        }
    } else {
        header('Location: student_login.php?error=Student ID not found.');
        exit();
    }
} else {
    header('Location: student_login.php');
    exit();
}
