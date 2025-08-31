<?php
session_start();

// Check if user is logged in and is a student
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'student') {
    header('Location: ../students/auth/student_login.php');
    exit();
}

require_once '../includes/db_connection.php';

// Ensure the database connection is initialized
if (!$conn) {
    die("Database connection not initialized.");
}

// Fetch user's profile picture
$user_id = $_SESSION['user_id'];
$sql = "SELECT photo_url FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Statement preparation failed: " . $conn->error);
}

$stmt->bind_param("s", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$profile_photo = $user['photo_url'] ?? '../includes/img/default_user_profile2.png';
$stmt->close();

// Fetch voting history
$sql = "
    SELECT elections.title AS election_title, 
           votes.timestamp, 
           positions.position_name, 
           CONCAT(users.first_name, ' ', users.last_name) AS candidate_name
    FROM votes
    JOIN elections ON votes.election_id = elections.id
    JOIN candidates ON votes.candidate_id = candidates.id
    JOIN positions ON candidates.position_id = positions.id
    JOIN users ON candidates.user_id = users.id
    WHERE votes.user_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Statement preparation failed: " . $conn->error);
}

$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$voting_history = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Votes | Pollify</title>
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
                <h1 class="dashboard-title">My Votes</h1>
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
    <div class="student_my_vote_container">
        <h1 class="main_heading">Voting History</h1>
        <div class="vote_history_con">
            <?php if (count($voting_history) > 0): ?>
                <?php foreach ($voting_history as $vote): ?>
                    <div class="vote_history_card">
                        <p class="vote_info">Voted for
                            <span class="candidate_name_span"><?php echo htmlspecialchars($vote['candidate_name']); ?></span> as
                            <span class="position_name_span"><?php echo htmlspecialchars($vote['position_name']); ?></span> in
                            <span class="election_title_span"><?php echo htmlspecialchars($vote['election_title']); ?></span>
                        </p>
                        <p class="vote_info vote_info_time"><?php echo date('M j, Y h:i A', strtotime($vote['timestamp'])); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no_history_message">You have not voted in any elections yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>