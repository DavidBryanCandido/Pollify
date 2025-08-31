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

// Fetch election ID from GET parameters (ensure it's valid)
$election_id = isset($_GET['id']) ? $_GET['id'] : '';
if (empty($election_id)) {
    die("Invalid election ID.");
}

// Fetch election details
$election_query = "SELECT title, status FROM elections WHERE id = ?";
$election_stmt = $conn->prepare($election_query);
$election_stmt->bind_param("s", $election_id); // Use "s" for string
$election_stmt->execute();
$election_result = $election_stmt->get_result();
$election = $election_result->fetch_assoc();

if (!$election) {
    die("Election not found.");
}

// Check if the election is not ongoing
if ($election['status'] !== 'ongoing') {
    $_SESSION['error_message'] = 'This election is closed or not ongoing at the moment.';
    header('Location: student_all_elections.php');
    exit();
}

// Fetch positions
$sql_positions = "SELECT * FROM positions WHERE id IN (
    SELECT position_id FROM candidates WHERE election_id = ?
)";
$stmt_positions = $conn->prepare($sql_positions);
$stmt_positions->bind_param('s', $election_id);
$stmt_positions->execute();
$result_positions = $stmt_positions->get_result();

// Prepare an array to store positions and candidates
$positions_with_candidates = [];

while ($position = $result_positions->fetch_assoc()) {
    $position_id = $position['id'];

    // Fetch candidates for the current position
    $sql_candidates = "SELECT c.*, u.first_name, u.last_name, u.photo_url, p.party_name
                       FROM candidates c
                       JOIN users u ON c.user_id = u.id
                       LEFT JOIN partylist p ON c.partylist_id = p.id
                       WHERE c.position_id = ? AND c.election_id = ?";
    $stmt_candidates = $conn->prepare($sql_candidates);
    $stmt_candidates->bind_param('ss', $position_id, $election_id);
    $stmt_candidates->execute();
    $result_candidates = $stmt_candidates->get_result();

    // Add position and its candidates to the array
    $positions_with_candidates[] = [
        'position' => $position,
        'candidates' => $result_candidates->fetch_all(MYSQLI_ASSOC),
    ];
}


// Fetch user's profile picture
$user_id = $_SESSION['user_id'];
$sql = "SELECT photo_url FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Statement preparation failed: " . $conn->error);
}

$stmt->bind_param("s", $user_id);
if (!$stmt->execute()) {
    die("Error executing profile picture query: " . $stmt->error);
}

$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$profile_photo = $user['photo_url'] ?? '../includes/img/default_user_profile2.png';

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Pollify</title>
    <link rel="stylesheet" href="../includes/css/student_dashboard_style.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="admin_nav">
        <div class="container">
            <div class="back_text_con">
                <a href="student_all_elections.php" class="back_text">
                    <img src="../includes/img/left_arrow_white.png" alt="">
                    Back
                </a>
                <h1 class="dashboard-title">Election Details</h1>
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
    <div class="student_dashboard_container">
        <!-- Blue Election Title Header -->
        <div class="grid_vote_title_h1_con">
            <h1 class="grid_vote_title_h1"><?php echo htmlspecialchars($election['title']); ?></h1>
        </div>
        <form action="student_submit_vote.php" method="POST">
            <?php foreach ($positions_with_candidates as $entry): ?>
                <div class="grid_card_position" style="margin-bottom:2rem; background-color: #fff; width: 100%; padding: 1rem; border-radius: 8px;">
                    <div class="grid_card_in_position" style="width: 100%;">
                        <h1 class="grid_vote_position"><?php echo htmlspecialchars($entry['position']['position_name']); ?></h1>
                        <div class="grid_vote_container">
                            <?php foreach ($entry['candidates'] as $candidate): ?>
                                <div class="grid_vote_card">
                                    <div class="grid_vote_card_in">
                                        <div class="grid_profile_con">
                                            <img src="<?php echo htmlspecialchars($candidate['photo_url'] ?: '../includes/img/default_user_profile.png'); ?>" alt="">
                                        </div>
                                        <p class="grid_vote_candidate_name">
                                            <?php echo htmlspecialchars($candidate['first_name'] . ' ' . $candidate['last_name']); ?>
                                        </p>
                                        <p class="grid_vote_candidate_party">
                                            Party: <?php echo htmlspecialchars($candidate['party_name'] ?: 'Independent'); ?>
                                        </p>
                                    </div>
                                    <div class="radio-card">
                                        <input type="radio" id="candidate_<?php echo $candidate['id']; ?>"
                                            name="position_<?php echo $entry['position']['id']; ?>"
                                            value="<?php echo $candidate['id']; ?>" required>
                                        <label for="candidate_<?php echo $candidate['id']; ?>">
                                            <div class="radio-card-content">
                                                <p class="radio-card-text">Vote</p>
                                                <div class="radio-card-icon">
                                                    <img src="../includes/img/vote_icon.png" alt="Vote Icon">
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="student_submit_vote_btn_con">
                <input type="hidden" name="election_id" value="<?php echo htmlspecialchars($election_id); ?>">
                <button type="submit" class="student_submit_vote">Submit Vote</button>
            </div>
        </form>
    </div>
</body>

</html>