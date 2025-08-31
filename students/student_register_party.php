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

$database = new Database();
$conn = $database->connect();
$student_id = $_SESSION['student_id'];

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $election_id = $_POST['election_id'];
    $party_name = $_POST['party_name'];
    $party_leader_name = $_POST['party_leader_name'];
    $vision = $_POST['vision'];
    $mission = $_POST['mission'];
    $target_dir = "uploads/";

    // Ensure the uploads directory exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (empty($party_name)) {
        $error = "Party name is required.";
    }

    if (empty($error)) {
        // Fetch election details
        $stmt = $conn->prepare("SELECT start_date, end_date FROM elections WHERE id = ?");
        $stmt->bind_param("s", $election_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $election = $result->fetch_assoc();

        if ($election && strtotime($election['start_date']) > time()) {
            // Register party
            $partylist_id = uniqid();
            $status = 'pending'; // Set the default status for party list

            // Include all required fields in the insert statement
            $stmt = $conn->prepare("INSERT INTO partylist (id, election_id, party_name, party_leader_name, vision, mission, created_by, status, is_finalized) VALUES (?, ?, ?, ?, ?, ?, ?, ?, TRUE)");
            $stmt->bind_param("ssssssss", $partylist_id, $election_id, $party_name, $party_leader_name, $vision, $mission, $_SESSION['user_id'], $status);

            if ($stmt->execute()) {
                // Update the user's partylist_id
                $update_user = $conn->prepare("UPDATE users SET partylist_id = ? WHERE id = ?");
                $update_user->bind_param("ss", $partylist_id, $_SESSION['user_id']);
                $update_user->execute();

                foreach ($_POST['positions'] as $position_id => $candidate_details) {
                    // Handle photo upload
                    $photo = $_FILES['positions']['tmp_name'][$position_id]['photo_url'];
                    $photo_name = $_FILES['positions']['name'][$position_id]['photo_url'];
                    $photo_url = '';

                    if (!empty($photo) && is_uploaded_file($photo)) {
                        $file_extension = pathinfo($photo_name, PATHINFO_EXTENSION);
                        $unique_filename = uniqid('photo_', true) . '.' . $file_extension;
                        $photo_url = $target_dir . $unique_filename;

                        if (!move_uploaded_file($photo, $photo_url)) {
                            $error = "Error uploading photo for " . htmlspecialchars($candidate_details['first_name']) . " " . htmlspecialchars($candidate_details['last_name']);
                            break;
                        }
                    } else {
                        $error = "Photo upload is required for " . htmlspecialchars($candidate_details['first_name']) . " " . htmlspecialchars($candidate_details['last_name']);
                        break;
                    }

                    // Check if user already exists
                    $check_user_query = "SELECT id, email FROM users WHERE student_id = ?";
                    $stmt = $conn->prepare($check_user_query);
                    $stmt->bind_param("s", $candidate_details['student_id']);
                    $stmt->execute();
                    $user_result = $stmt->get_result();
                    $user_id = null;
                    $email = $candidate_details['email'];

                    if ($user_result->num_rows > 0) {
                        // User exists, check if email needs to be updated
                        $user = $user_result->fetch_assoc();
                        $user_id = $user['id'];

                        if ($user['email'] !== $email) {
                            $update_email_query = "UPDATE users SET email = ? WHERE id = ?";
                            $stmt = $conn->prepare($update_email_query);
                            $stmt->bind_param("ss", $email, $user_id);
                            $stmt->execute();
                        }
                    } else {
                        // Create new user
                        $user_id = uniqid();
                        $password = $candidate_details['student_id'] . $candidate_details['last_name'];
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                        $stmt = $conn->prepare("INSERT INTO users (id, student_id, first_name, last_name, role, hashed_password, email, program, year_level) VALUES (?, ?, ?, ?, 'student', ?, ?, ?, ?)");
                        $stmt->bind_param("sssssssi", 
                            $user_id, 
                            $candidate_details['student_id'], 
                            $candidate_details['first_name'], 
                            $candidate_details['last_name'], 
                            $hashed_password, 
                            $email,
                            $candidate_details['program'],
                            $candidate_details['year_level']
                        );
                        if (!$stmt->execute()) {
                            $error = "Error creating user: " . $stmt->error;
                            break;
                        }
                    }

                    // Insert candidate record
                    $candidate_id = uniqid();
                    $stmt = $conn->prepare("INSERT INTO candidates (id, election_id, user_id, student_id, first_name, last_name, position_id, partylist_id, platform, photo_url, achievements, leadership_experience, vision, mission, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
                    $stmt->bind_param(
                        "ssssssssssssss",
                        $candidate_id,
                        $election_id,
                        $user_id,
                        $candidate_details['student_id'],
                        $candidate_details['first_name'],
                        $candidate_details['last_name'],
                        $position_id,
                        $partylist_id,
                        $candidate_details['platform'],
                        $photo_url,
                        $candidate_details['achievements'],
                        $candidate_details['leadership_experience'],
                        $candidate_details['vision'],
                        $candidate_details['mission']
                    );

                    if (!$stmt->execute()) {
                        $error = "Error registering candidate: " . $stmt->error;
                        break;
                    }
                }

                if (empty($error)) {
                    $success = "Your party and candidates have been successfully registered.";
                    header('Location: ../students/student_dashboard.php');
                    exit;
                }
            } else {
                $error = "Error registering party list: " . $stmt->error;
            }
        } else {
            $error = "Election not found or already started.";
        }
    }
}

// Fetch elections for the dropdown
$result = $conn->query("SELECT id, title FROM elections WHERE status = 'scheduled' OR status = 'ongoing'");
if (!$result) {
    $error = "Error fetching elections: " . $conn->error;
} else {
    $elections = $result->fetch_all(MYSQLI_ASSOC);
    if (empty($elections)) {
        $error = "No active elections available at this time.";
    }
}

// Fetch positions for the dropdown
$result = $conn->query("SELECT id, position_name FROM positions");
if (!$result) {
    $error = "Error fetching positions: " . $conn->error;
} else {
    $positions = $result->fetch_all(MYSQLI_ASSOC);
    if (empty($positions)) {
        $error = "No positions available.";
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Party & Candidates - Pollify</title>
    <link rel="stylesheet" href="../includes/css/student_dashboard_style.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .form-input {
            border-radius: 0.375rem;
            padding: 0.5rem;
            width: 100%;
            border: 1px solid #ddd;
            background-color: #f9fafb;
        }

        .form-input:focus {
            border-color: #4b82f7;
            outline: none;
        }

        .form-label {
            font-size: 0.875rem;
            color: #4A4A4A;
            margin: 0.5rem 0;
        }

        .form-label-head {
            font-size: 1rem;
            color: rgb(0, 0, 0);
            font-weight: bold;
            margin-top: 1rem;
        }

        .mb-4 {
            padding: .5rem 0;
        }

        .error-message {
            color: red;
            font-size: 0.875rem;
        }

        .success-message {
            color: green;
            font-size: 0.875rem;
        }

        button {
            background-color: #4b82f7;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background-color: #3778d4;
        }
    </style>
</head>

<body class="bg-gray-100">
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

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-semibold mb-4">Register your Party List and Candidates</h1>

        <?php if ($error): ?>
            <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
            <p class="success-message"><?php echo $success; ?></p>
        <?php endif; ?>

        <form action="student_register_party.php" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-6">
            <!-- Election and Party List inputs -->
            <div class="mb-4">
                <label for="election_id" class="form-label">Election:</label>
                <select name="election_id" id="election_id" required class="form-input">
                    <option value="">-- Select Election --</option>
                    <?php foreach ($elections as $election): ?>
                        <option value="<?php echo htmlspecialchars($election['id']); ?>">
                            <?php echo htmlspecialchars($election['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label for="party_name" class="form-label">Party List Name</label>
                <input type="text" name="party_name" id="party_name" required class="form-input">
            </div>

            <div class="mb-4">
                <label for="party_leader_name" class="form-label">Party Leader Name</label>
                <input type="text" name="party_leader_name" id="party_leader_name" required class="form-input">
            </div>

            <div class="mb-4">
                <label for="vision" class="form-label">Party Vision</label>
                <textarea name="vision" id="vision" required class="form-input" rows="3"></textarea>
            </div>

            <div class="mb-4">
                <label for="mission" class="form-label">Party Mission</label>
                <textarea name="mission" id="mission" required class="form-input" rows="3"></textarea>
            </div>

            <!-- Positions and Candidate Inputs -->
            <?php foreach ($positions as $position): ?>
                <div class="mb-4">
                    <label class="form-label-head">Candidate for <?php echo htmlspecialchars($position['position_name']); ?></label>

                    <input type="hidden" name="positions[<?php echo $position['id']; ?>][position_id]" value="<?php echo $position['id']; ?>"> <br>

                    <label class="form-label">Student ID</label>
                    <input type="text" name="positions[<?php echo $position['id']; ?>][student_id]" class="form-input" required>
                    
                    <label class="form-label">First Name</label>
                    <input type="text" name="positions[<?php echo $position['id']; ?>][first_name]" class="form-input" required>
                    
                    <label class="form-label">Last Name</label>
                    <input type="text" name="positions[<?php echo $position['id']; ?>][last_name]" class="form-input" required>
                    
                    <label class="form-label">Email</label>
                    <input type="email" name="positions[<?php echo $position['id']; ?>][email]" class="form-input" required>
                    
                    <label class="form-label">Program</label>
                    <select name="positions[<?php echo $position['id']; ?>][program]" class="form-input" required>
                        <option value="BSIT">BSIT</option>
                        <option value="BSCS">BSCS</option>
                        <option value="BSEMC">BSEMC</option>
                    </select>
                    
                    <label class="form-label">Year Level</label>
                    <input type="number" name="positions[<?php echo $position['id']; ?>][year_level]" class="form-input" required min="1" max="4">
                    
                    <label class="form-label">Platform</label>
                    <input type="text" name="positions[<?php echo $position['id']; ?>][platform]" class="form-input" required>
                    
                    <label class="form-label">Photo</label>
                    <input type="file" name="positions[<?php echo $position['id']; ?>][photo_url]" class="form-input" required>
                    
                    <label class="form-label">Achievements</label>
                    <input type="text" name="positions[<?php echo $position['id']; ?>][achievements]" class="form-input">
                    
                    <label class="form-label">Leadership Experience</label>
                    <input type="text" name="positions[<?php echo $position['id']; ?>][leadership_experience]" class="form-input">
                    
                    <label class="form-label">Vision</label>
                    <input type="text" name="positions[<?php echo $position['id']; ?>][vision]" class="form-input">
                    
                    <label class="form-label">Mission</label>
                    <input type="text" name="positions[<?php echo $position['id']; ?>][mission]" class="form-input">
                </div>
            <?php endforeach; ?>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</body>

</html>