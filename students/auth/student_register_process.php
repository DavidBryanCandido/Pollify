<?php
// Database connection
require_once '../../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize input data
    $student_id = trim(mysqli_real_escape_string($conn, $_POST['student_id']));
    $first_name = trim(mysqli_real_escape_string($conn, $_POST['first_name']));
    $last_name = trim(mysqli_real_escape_string($conn, $_POST['last_name']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $course = trim(mysqli_real_escape_string($conn, $_POST['course']));
    $year_level = trim(mysqli_real_escape_string($conn, $_POST['year_level']));

    // Validate passwords match
    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Default role, status, and remember_token
    $role = 'student';
    $status = 'active';
    $remember_token = NULL; // Set to NULL initially

    // Check if email or student ID already exists
    $checkQuery = "SELECT * FROM users WHERE email = '$email' OR student_id = '$student_id'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        die("Email or Student ID already exists.");
    }

    // Insert new user into the database
    $query = "INSERT INTO users (id, email, student_id, first_name, last_name, course, year_level, hashed_password, remember_token, role, status, created_at) 
    VALUES (UUID(), '$email', '$student_id', '$first_name', '$last_name', '$course', '$year_level', '$hashed_password', '$remember_token', '$role', '$status', NOW())";


    if (mysqli_query($conn, $query)) {
        // Redirect to login page or show success message
        header("Location: ../../students/auth/student_login.php?success=1");
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }
}

// Close database connection
mysqli_close($conn);
