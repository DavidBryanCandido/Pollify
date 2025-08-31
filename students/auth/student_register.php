<?php
session_start();
require_once '../../includes/db_connection.php';

// If already logged in, redirect to student dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['role'] === 'student') {
    header('Location: ../students/student_dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - Pollify</title>
    <link rel="stylesheet" href="../../includes/css/student_styles.css">
</head>

<body>
    <div class="container">
        <!-- Left Panel - Decorative -->
        <div class="decorative-panel Left_Panel">
            <div class="panel-content">
                <img src="../../includes/img/register_white.png" class=" panel-icon" alt="">
                <i class=" panel-icon"></i>
                <h1 class="panel-heading">Create Account</h1>
                <p class="panel-description">Join the student voting community</p>
                <div class="feature-item">
                    <img src="../../includes/img/check_white.png" class=" feature-icon" />
                    <span class="feature-text">Quick and Easy Registration</span>
                </div>
                <div class="feature-item">
                    <img src="../../includes/img/shield.png" class="feature-icon" />
                    <span class="feature-text">Secure Account Creation</span>
                </div>
                <div class="feature-item">
                    <img src="../../includes/img/vote2.png" class="feature-icon" />
                    <span class="feature-text">Access to Student Elections</span>
                </div>
            </div>
        </div>


        <!-- Right Panel -->
        <div class="right-panel">
            <div class="form-container">

                <!-- Registration Form -->
                <form id="registerForm" method="POST" action="student_register_process.php">
                    <!-- Student ID -->
                    <div class="form-group">
                        <label for="student_id">Student ID</label>
                        <div class="relative">
                            <img src="../../includes/img/id.png" alt="">
                            <input type="text" id="student_id" name="student_id" required placeholder="Enter your student ID" class="form-group-input">
                        </div>
                    </div>

                    <!-- Name Fields -->
                    <div class="name-group">
                        <div class="form-group f_l">
                            <label for="first_name">First Name</label>
                            <div class="relative">
                                <img src="../../includes/img/user.png" alt="">
                                <input type="text" id="first_name" name="first_name" required placeholder="Enter your first name" class="form-group-input">
                            </div>
                        </div>
                        <div class="form-group f_l" style="margin-left: 16px;">
                            <label for="last_name">Last Name</label>
                            <div class="relative">
                                <img src="../../includes/img/user.png" alt="">
                                <input type="text" id="last_name" name="last_name" required placeholder="Enter your last name" class="form-group-input">
                            </div>
                        </div>
                    </div>


                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="relative">
                            <img src="../../includes/img/email.png" alt="">
                            <input type="email" id="email" name="email" required placeholder="Enter your email" class="form-group-input">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="relative">
                            <img src="../../includes/img/lock.png" alt="">
                            <input type="password" id="password" name="password" required placeholder="Create a password" class="form-group-input">
                            <button type="button" id="togglePassword" class="toggle-password2">
                                <img src="../../includes/img/close_eye.png" alt="Toggle Password">
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <div class="relative">
                            <img src="../../includes/img/lock.png" alt="">
                            <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm your password" class="form-group-input">
                            <button type="button" id="toggleConfirmPassword" class="toggle-password2">
                                <img src="../../includes/img/close_eye.png" alt="Toggle Password">
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="form-button"><img src="../../includes/img/register_white2.png" alt="">Create Account</button>
                    <!-- Login Link -->
                    <p class="link">
                        Already have an account? <a href="../../students/auth/student_login.php">Login here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Password Visibility for Password Field
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const togglePasswordImage = togglePassword.querySelector('img');

        togglePassword.addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                togglePasswordImage.src = '../../includes/img/open_eye.png';
            } else {
                passwordInput.type = 'password';
                togglePasswordImage.src = '../../includes/img/close_eye.png';
            }
        });

        // Toggle Password Visibility for Confirm Password Field
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const toggleConfirmPasswordImage = toggleConfirmPassword.querySelector('img');

        toggleConfirmPassword.addEventListener('click', () => {
            if (confirmPasswordInput.type === 'password') {
                confirmPasswordInput.type = 'text';
                toggleConfirmPasswordImage.src = '../../includes/img/open_eye.png';
            } else {
                confirmPasswordInput.type = 'password';
                toggleConfirmPasswordImage.src = '../../includes/img/close_eye.png';
            }
        });
    });
</script>

</html>