<?php
session_start();
require_once '../../includes/db_connection.php';

// If already logged in, redirect to student dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['role'] === 'student') {
    header('Location: ../student_dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - Pollify</title>
    <link rel="stylesheet" href="../../includes/css/student_styles.css">
</head>

<body>
    <div class="student_main">
        <div class="Left_Panel">
            <div class="student_left_con">
                <img src="../../includes/img/student_login_icon.png" alt="Student Login Icon">
                <h1 style="color: #f0f8ff;">Student Portal</h1>
                <p>Exercise your right to vote in the student elections</p>
                <div class="cent">
                    <div class="login_left_icons">
                        <img src="../../includes/img/vote.png" alt="">
                        <p>Cast Your Vote Securely</p>
                    </div>
                    <div class="login_left_icons">
                        <img src="../../includes/img/users.png" alt="">
                        <p>View Candidate Profiless</p>
                    </div>
                    <div class="login_left_icons">
                        <img src="../../includes/img/stats2.png" alt="">
                        <p>Track Election Updates</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="right_Panel">
            <div class="login-wrapper">
                <!-- Logo and Title for Mobile -->
                <div class="logo-title-mobile">
                    <i class="icon-shield"></i>
                    <h1 class="title-student-portal">Student Portal</h1>
                </div>

                <!-- Error Message Container -->
                <div id="errorContainer" class="error-container">
                    <p id="errorMessage" class="error-message"></p>
                </div>

                <!-- Login Form -->
                <div class="form-container">
                    <form id="loginForm" class="form-spacing" method="POST" action="student_login_process.php">
                        <?php if (isset($_GET['error'])): ?>
                            <div class="error-message">
                                <?php echo htmlspecialchars($_GET['error']); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
                            <div class="success-message">
                                You have successfully logged out.
                            </div>
                        <?php endif; ?>

                        <!-- Student ID -->
                        <div>
                            <label for="student_id" class="label">Student ID</label>
                            <div class="input-container">
                                <img class="icon-input" src="../../includes/img/id.png" alt="">
                                <input type="text" id="student_id" name="student_id" required class="input-field" placeholder="Enter your Student ID">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="label">Password</label>
                            <div class="input-container">
                                <img class="icon-input" src="../../includes/img/lock.png" alt="">
                                <input type="password" id="password" name="password" required class="input-field" placeholder="Enter your password">
                                <button type="button" id="togglePassword" class="toggle-password">
                                    <img src="../../includes/img/close_eye.png" alt="Toggle Password">
                                </button>
                            </div>
                        </div>
                        <!-- Remember Me -->
                        <div class="remember-me-container">
                            <div>
                                <input type="checkbox" id="remember_me" name="remember_me" class="checkbox">
                                <label for="remember_me" class="label-remember">Remember me</label>
                            </div>
                        </div>
                        <!-- Login Button -->
                        <button type="submit" id="loginButton" class="login-button">
                            <img src="../../includes/img/login.png" alt=""> Sign in
                        </button>
                        <!-- Register Link -->
                        <div class="Register_con">
                            <p class="register_p">
                                Don't have an account?
                                <a href="../../students/auth/student_register.php" class="register_a">
                                    Register here
                                </a>
                            </p>
                        </div>
                    </form>
                </div>


                <!-- Back to Admin Login -->
                <!-- <div class="admin_login_link">
                    <a href="../../admin/auth/admin_login.php" class="admin_login_link_a">
                        <img src="../../includes/img/admin.png" alt="Admin Login" class="icon-img" /> Admin Login
                    </a>
                </div> -->
            </div>
        </div>
    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleImage = togglePassword.querySelector('img');

        if (togglePassword && passwordInput && toggleImage) {
            togglePassword.addEventListener('click', () => {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleImage.src = '../../includes/img/open_eye.png';
                } else {
                    passwordInput.type = 'password';
                    toggleImage.src = '../../includes/img/close_eye.png';
                }
            });
        }
    });
</script>

</html>