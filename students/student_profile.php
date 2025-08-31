<?php
session_start();

// Check if the user is logged in and is a student
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'student') {
    header('Location: ../students/auth/student_login.php');
    exit();
}

require_once '../includes/db_connection.php';
if (!$conn) {
    die("Database connection not initialized.");
}

// Ensure the session ID exists
if (!isset($_SESSION['user_id'])) {
    die("Session ID is not set. Please log in again.");
}

$user_id = $_SESSION['user_id'];

// Fetch user's profile information
$sql = "SELECT first_name, last_name, photo_url, partylist_id FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$profile_photo = $user['photo_url'] ?? '../includes/img/default_user_profile2.png';
$partylist_id = $user['partylist_id'];

// Initialize arrays for UI population
$party_members = [];
$party_requests = [];

// Fetch party members if the user is a party leader
if ($partylist_id) {
    $sql_members = "
        SELECT u.first_name, u.last_name, u.photo_url, p.position_name
        FROM candidates c
        JOIN users u ON c.user_id = u.id
        JOIN positions p ON c.position_id = p.id
        WHERE c.partylist_id = ? 
        ORDER BY p.rank ASC";
    $stmt_members = $conn->prepare($sql_members);
    $stmt_members->bind_param("s", $partylist_id);
    $stmt_members->execute();
    $party_members = $stmt_members->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    // Fetch party requests if the user is not part of a party
    $sql_requests = "
        SELECT pr.id AS request_id, u.first_name, u.last_name, u.photo_url, p.party_name
        FROM party_requests pr
        JOIN users u ON pr.requester_id = u.id
        JOIN partylist p ON pr.party_id = p.id
        WHERE pr.requested_member_id = ? AND pr.status = 'pending'";
    $stmt_requests = $conn->prepare($sql_requests);
    $stmt_requests->bind_param("s", $user_id);
    $stmt_requests->execute();
    $party_requests = $stmt_requests->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Initialize variables
$party_name = "No party assigned";

// Fetch the party name if the user has a partylist ID
if ($partylist_id) {
    $sql_party = "SELECT party_name, status FROM partylist WHERE id = ?";
    $stmt_party = $conn->prepare($sql_party);
    $stmt_party->bind_param("s", $partylist_id);
    $stmt_party->execute();
    $result_party = $stmt_party->get_result();
    $party = $result_party->fetch_assoc();
    $party_name = $party['party_name'] ?? "Unknown Party";
    $party_status = $party['status'] ?? "Unknown Status";
}

// Fetch user's profile information
$sql = "SELECT first_name, last_name,email, program, year_level, photo_url, partylist_id FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();


// Fallback values for missing fields
$profile_photo = $user['photo_url'] ?? '../includes/img/default_user_profile2.png';
$partylist_id = $user['partylist_id'] ?? null;
$first_name = $user['first_name'] ?? 'N/A';
$last_name = $user['last_name'] ?? 'N/A';
$email = $user['email'] ?? 'N/A';
$program = $user['program'] ?? 'N/A';
$year_level = $user['year_level'] ?? 'N/A';

// Debugging
// echo "Party Members: " . htmlspecialchars(json_encode($party_members));
// echo "Party Requests: " . htmlspecialchars(json_encode($party_requests));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | Pollify</title>
    <link rel="stylesheet" href="../includes/css/student_dashboard_style.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="admin_nav">
        <div class="container">
            <div class="back_text_con">
                <a href="student_dashboard.php" class="back_text">
                    <img src="../includes/img/left_arrow_white.png" alt="">
                    Back
                </a>
                <h1 class="dashboard-title">Student Profile</h1>
            </div>
            <div style="display: flex; align-items: center;">
                <div class="profile_con">
                    <a href="student_profile.php">
                        <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="" class="profile_img">
                    </a>
                </div>
                <span class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="../students/auth/student_logout.php" class="logout-link">
                    <img src="../includes/img/logout.png" alt="->"> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="student_profile_container">
        <div class="grid_profile_container">
            <?php if ($partylist_id && !empty($party_members)): ?>
                <!-- Display Party Members -->
                <div class="grid_profile_card div1">
                    <div class="grid_profile_card_in">
                        <div class="profile_Members_con">
                            <h2 class="h2_title">Your Party Members</h2>
                            <p style="font-style: italic; margin-top: 5px;text-align: center;"><?php echo htmlspecialchars($party_name); ?></p>
                            <p style="font-style: italic; margin-top: 5px;text-align: center; color: <?php echo $party_status === 'pending' ? '#f59e0b' : ($party_status === 'approved' ? '#10b981' : '#ef4444'); ?>">
                                Status: <?php echo ucfirst(htmlspecialchars($party_status)); ?>
                            </p>
                        </div>
                        <div class="outer_vertical_scroll_con">
                            <div class="vertical_scroll_con">
                                <?php if (!empty($party_members)): ?>
                                    <?php foreach ($party_members as $member): ?>
                                        <div class="grid_profile_party_request_con">
                                            <div class="grid_profile_party_img_con">
                                                <img src="<?php echo htmlspecialchars($member['photo_url']); ?>" alt="" class="grid_profile_party_img">
                                            </div>
                                            <div class="grid_profile_party_details">
                                                <p class="grid_profile_party_details_p requester_name_text">
                                                    <?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?>
                                                </p>
                                                <p class="grid_profile_party_details_p">
                                                    <?php echo htmlspecialchars($member['position_name']); ?>
                                                </p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p style="text-align: center; color: #666; padding: 1rem;">No party members found.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php elseif (!empty($party_requests)): ?>
                <!-- Display Party Requests -->
                <div class="grid_profile_card div1">
                    <div class="grid_profile_card_in">
                        <h2 class="h2_title">Party Requests</h2>
                        <?php foreach ($party_requests as $request): ?>
                            <div class="grid_profile_party_request_con">
                                <div class="grid_profile_party_t_b">
                                    <div class="grid_profile_party_img_con">
                                        <img src="<?php echo htmlspecialchars($request['photo_url']); ?>" alt="" class="grid_profile_party_img">
                                    </div>
                                    <div class="grid_profile_party_details">
                                        <p class="grid_profile_party_details_p requester_name_text">
                                            <?php echo htmlspecialchars($request['first_name'] . ' ' . $request['last_name']); ?>
                                        </p>
                                        <p class="grid_profile_party_details_p">
                                            Party Name: <?php echo htmlspecialchars($request['party_name']); ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="grid_profile_party_t_b grid_profile_party_bottom">
                                    <!-- Display the error message if it exists -->
                                    <?php if (isset($_SESSION['error_message'])): ?>
                                        <div id="error-message" style="margin-bottom: 1rem; color: red; font-size: 14px; font-style: italic;">
                                            <?php echo $_SESSION['error_message']; ?>
                                        </div>
                                        <?php unset($_SESSION['error_message']); ?>
                                    <?php endif; ?>
                                    <!-- Display the error message if it exists -->
                                    <?php if (isset($_SESSION['success_message'])): ?>
                                        <div id="success-message" style="margin-bottom: 1rem; color: red; font-size: 14px; font-style: italic;">
                                            <?php echo $_SESSION['success_message']; ?>
                                        </div>
                                        <?php unset($_SESSION['success_message']); ?>
                                    <?php endif; ?>
                                    <form action="handle_party_request.php" method="post" style="display: inline;">
                                        <input type="hidden" name="request_id" value="<?php echo htmlspecialchars($request['request_id']); ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="status_party_btn status_party_btn_reject">Reject</button>
                                    </form>
                                    <form action="handle_party_request.php" method="post" style="display: inline;">
                                        <input type="hidden" name="request_id" value="<?php echo htmlspecialchars($request['request_id']); ?>">
                                        <input type="hidden" name="action" value="accept">
                                        <button type="submit" class="status_party_btn status_party_btn_accept">Accept</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- General Content -->
            <div class="grid_profile_card div2">
                <form action="student_update_profile.php" method="post" enctype="multipart/form-data">
                    <div class="grid_profile_card_in">
                        <div class="profile_title_con">
                            <h2 class="h2_title">Profile</h2>
                        </div>
                        <div class="parent">
                            <div class="user_profile_top user_div1">
                                <div class="user_profile_con">
                                    <img src="<?php echo htmlspecialchars($profile_photo); ?>" alt="" class="user_profile_img">
                                </div>
                                <label for="profilePhoto" class="photo_upload_label" id="changePhotoLabel" style="pointer-events: none; opacity: 0.5;">Change Profile</label>

                                <input type="file" name="profilePhoto" id="profilePhoto" accept="image/*" style="display: none;">
                                <span style="text-align: center; margin-top: 0.5rem;">Student ID: <?php echo htmlspecialchars($_SESSION['student_id']); ?></span>
                                <button type="button" id="editProfileBtn">Edit Profile</button>
                                <button type="submit" id="saveProfileBtn" style="display: none;">Save Edit</button>
                            </div>
                            <div class="user_div2">
                                <label for="firstname">First Name</label>
                                <input class="input-field user_div2_input" type="text" name="firstname" id="firstname" value="<?php echo htmlspecialchars($user['first_name']); ?>" disabled>

                                <label for="lastname">Last Name</label>
                                <input class="input-field user_div2_input" type="text" name="lastname" id="lastname" value="<?php echo htmlspecialchars($user['last_name']); ?>" disabled>

                                <label for="email">Email</label>
                                <input class="input-field user_div2_input" type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" autocomplete=FALSE  disabled>

                                <label for="program">Program</label>
                                <input class="input-field user_div2_input" type="text" name="program" id="program" value="<?php echo htmlspecialchars($user['program']); ?>" disabled>

                                <label for="year_level">Year Level</label>
                                <input class="input-field user_div2_input" type="text" name="year_level" id="year_level" value="<?php echo htmlspecialchars($user['year_level']); ?>" disabled>
                            </div>
                            <div class="user_div3">
                                <div style="margin-bottom: 1rem;">
                                    <label for="password" class="form-label">New Password</label>
                                    <div class="input-container">
                                        <img class="icon-input" src="../includes/img/lock.png" alt="Lock Icon">
                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="input-field-pass"
                                            placeholder="Enter a new password"
                                            disabled>
                                        <button type="button" id="togglePassword" class="toggle-password">
                                            <img src="../includes/img/close_eye.png" alt="Toggle Password">
                                        </button>
                                    </div>

                                </div>
                                <div>
                                    <label for="confirm_password" class="form-label">Confirm Password</label>
                                    <div class="input-container">
                                        <img class="icon-input" src="../includes/img/lock.png" alt="Lock Icon">
                                        <input
                                            type="password"
                                            id="confirm_password"
                                            name="confirm_password"
                                            class="input-field-pass"
                                            placeholder="Re-enter the new password"
                                            disabled>
                                        <button type="button" id="toggleConfirmPassword" class="toggle-password">
                                            <img src="../includes/img/close_eye.png" alt="Toggle Password">
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>




                    </div>
                </form>

            </div>
        </div>
    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editButton = document.getElementById('editProfileBtn'); // Correct button ID
        const saveButton = document.getElementById('saveProfileBtn');
        const inputs = document.querySelectorAll('form input:not([type="file"])');
        const fileInput = document.getElementById('profilePhoto');
        const changePhotoLabel = document.getElementById('changePhotoLabel');

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('confirm_password');

        const updateToggleButtonsState = () => {
            const areFieldsDisabled = passwordInput.disabled || confirmPasswordInput.disabled;
            togglePassword.style.pointerEvents = areFieldsDisabled ? 'none' : 'auto';
            togglePassword.style.opacity = areFieldsDisabled ? 0.5 : 1;
            toggleConfirmPassword.style.pointerEvents = areFieldsDisabled ? 'none' : 'auto';
            toggleConfirmPassword.style.opacity = areFieldsDisabled ? 0.5 : 1;
        };

        editButton.addEventListener('click', function() {
            inputs.forEach(input => input.disabled = false);
            editButton.style.display = 'none';
            saveButton.style.display = 'inline-block';
            changePhotoLabel.style.pointerEvents = 'auto'; // Enable label
            changePhotoLabel.style.opacity = '1'; // Make label fully visible
            updateToggleButtonsState();
        });

        fileInput.addEventListener('change', function() {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.querySelector('.user_profile_img').src = e.target.result;
            };
            reader.readAsDataURL(fileInput.files[0]);
        });

        togglePassword.addEventListener('click', () => {
            if (passwordInput.disabled) return; // Prevent toggle if the field is disabled
            const isPasswordHidden = passwordInput.type === 'password';
            passwordInput.type = isPasswordHidden ? 'text' : 'password';
            togglePassword.querySelector('img').src = isPasswordHidden ? '../includes/img/open_eye.png' : '../includes/img/close_eye.png';
        });

        toggleConfirmPassword.addEventListener('click', () => {
            if (confirmPasswordInput.disabled) return; // Prevent toggle if the field is disabled
            const isConfirmPasswordHidden = confirmPasswordInput.type === 'password';
            confirmPasswordInput.type = isConfirmPasswordHidden ? 'text' : 'password';
            toggleConfirmPassword.querySelector('img').src = isConfirmPasswordHidden ? '../includes/img/open_eye.png' : '../includes/img/close_eye.png';
        });

        // Initialize the state of toggle buttons on page load
        updateToggleButtonsState();

        document.querySelector('form').addEventListener('submit', function(event) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password && password !== confirmPassword) {
                event.preventDefault();
                alert('Passwords do not match!');
            }
        });
    });

    document.querySelector('form').addEventListener('submit', function(event) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        if (password && password !== confirmPassword) {
            event.preventDefault();
            alert('Passwords do not match!');
        }
    });
</script>

</html>