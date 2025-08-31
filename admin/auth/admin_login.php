<?php
session_start();
require_once '../../includes/db_connection.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: ../admin_dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Pollify</title>
    <link rel="stylesheet" href="../../includes/css/admin_styles.css">
    <!-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> -->

</head>

<body>
    <div class="admin_main">
        <div class="admin_login_left">
            <div class="admin_left_con">
                <img src="../../includes/img/admin_login_icon.png" alt="Admin Login Icon">
                <h1 style="color: #f0f8ff;">Admin Portal</h1>
                <p>Manage and oversee the student voting system securely</p>
                <div class="cent">
                    <div class="login_left_icons">
                        <img src="../../includes/img/checkmark.png" alt="">
                        <p>Monitor Election Progress</p>
                    </div>
                    <div class="login_left_icons">
                        <img src="../../includes/img/student_login_icon.png" alt="">
                        <p>Manage Student Accounts</p>
                    </div>
                    <div class="login_left_icons">
                        <img src="../../includes/img/stats.png" alt="">
                        <p>View Real-time Results</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="admin_login_right">
            <div class="login-wrapper">
                <!-- Logo and Title for Mobile -->
                <div class="logo-title-mobile">
                    <i class="icon-shield"></i>
                    <h1 class="title-admin-portal">Admin Portal</h1>
                </div>

                <!-- Error Message Container -->
                <div id="errorContainer" class="error-container">
                    <p id="errorMessage" class="error-message"></p>
                </div>

                <!-- Login Form -->
                <div class="form-container">
                    <form id="loginForm" class="form-spacing" method="POST" action="admin_login_process.php">

                        <!-- Username/ID -->
                        <div>
                            <label for="email" class="label">Email</label>
                            <div class="input-container">
                                <img class="icon-input" src="../../includes/img/user.png" alt="">
                                <input type="text" id="email" name="email" required class="input-field" placeholder="Enter your email">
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
                    </form>
                </div>

                <!-- Back to Student Login -->
                <!-- <div class="back-link-container">
                    <a href="../../students/auth/student_login.php" class="back-link">
                        <img src="../../includes/img/student_grey.png" class=" fa-arrow-left"></img> Student Login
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
                    toggleImage.src = '../../includes/img/open_eye.png'; // Change to open eye
                } else {
                    passwordInput.type = 'password';
                    toggleImage.src = '../../includes/img/close_eye.png'; // Change to closed eye
                }
            });
        } else {
            console.error("Required elements not found.");
        }
    });

    $(document).ready(function() {

        function showError(message) {
            $('#errorMessage').text(message);
            $('#errorContainer').removeClass('hidden');
        }

        function hideError() {
            $('#errorContainer').addClass('hidden');
        }

        $('#loginForm').on('submit', function(e) {
            e.preventDefault();
            hideError();

            // Disable the login button and show loading state
            const loginButton = $('#loginButton');
            loginButton.prop('disabled', true);
            loginButton.html('<span class="inline-flex items-center"><i class="fas fa-spinner fa-spin mr-2"></i> Signing in...</span>');

            const formData = {
                email: $('#email').val(),
                password: $('#password').val(),
                remember_me: $('#remember_me').is(':checked') ? 1 : 0
            };

            $.ajax({
                url: 'admin_login_process.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect || '../admin_dashboard.php.php';
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        showError(response.message || 'An error occurred during login.');
                    } catch (e) {
                        showError('An unexpected error occurred. Please try again.');
                    }
                },
                complete: function() {
                    loginButton.prop('disabled', false);
                    loginButton.html('Sign in');
                }
            });
        });
    });
</script>

</html>