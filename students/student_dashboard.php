<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'student') {
    header('Location: ../students/auth/student_login.php');
    exit();
}

require_once '../includes/db_connection.php';
if (!$conn) {
    die("Database connection not initialized.");
}

$user_id = $_SESSION['user_id'];

// Check if user is a member of any party (accepted request)
$isPartyMember = false;
$sql = "SELECT pr.id FROM party_requests pr WHERE pr.requested_member_id = ? AND pr.status = 'accepted' LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $isPartyMember = true;
}
$stmt->close();

// Check if user is a party creator
$isFinalizedPartyCreator = false;
$checkPartyQuery = "SELECT p.id, p.status, p.is_finalized 
                   FROM partylist p 
                   WHERE p.created_by = ? 
                   AND (p.status = 'pending' OR p.status = 'approved')";
$stmt = $conn->prepare($checkPartyQuery);
$stmt->bind_param("s", $_SESSION['user_id']);
$stmt->execute();
$partyResult = $stmt->get_result();

if ($partyResult->num_rows > 0) {
    $party = $partyResult->fetch_assoc();
    $isFinalizedPartyCreator = true;
}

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
    <?php
    // Ensure the session ID exists
    if (!isset($_SESSION['user_id'])) {
        die("Session ID is not set. Please log in again.");
    }

    // Fetch user's profile picture URL from the database
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT photo_url FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id); // UUID is a string
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $profile_photo = $user['photo_url'] ?? '../includes/img/default_user_profile2.png';
    ?>
    <!-- Navigation -->
    <nav class="admin_nav">
        <div class="container">
            <div>
                <h1 class="dashboard-title">Pollify Dashboard</h1>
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
    <div class="recent-activity-container">
        <!-- grid -->
        <div class="grid_container">
            <div class="grid_card">
                <div class="grid_card_in">
                    <div class="grid_card_flex">
                        <h2 class="grip_title_h2">Active Elections</h2>
                        <img src="../includes/img/vote_blue.png" alt="" class="grid_title_icon">
                    </div>
                    <p class="grid_text grid_p">View and participate in ongoing elections.
                    </p><br><br>
                    <a href="student_all_elections.php" class="grid_text grid_a">
                        View Elections <img src="../includes/img/right_arrow_blue.png" alt="">
                    </a>
                </div>
            </div>
            <div class="grid_card">
                <div class="grid_card_in">
                    <div class="grid_card_flex">
                        <h2 class="grip_title_h2">My Votes</h2>
                        <img src="../includes/img/checkmark_green.png" alt="" class="grid_title_icon">
                    </div>

                    <p class="grid_text grid_p">Check your voting history and see your current votes.</p><br>
                    <a href="student_my_vote.php" class="grid_text grid_a">
                        View History <img src="../includes/img/right_arrow_blue.png" alt="">
                    </a>
                </div>
            </div>

            <div class="grid_card">
                <div class="grid_card_in">
                    <div class="grid_card_flex">
                        <h2 class="grip_title_h2">Register Party</h2>
                        <img src="../includes/img/candidates_purple.png" alt="" class="grid_title_icon">
                    </div>
                    <p class="grid_text grid_p">Request party membership and register your party for upcoming elections.</p><br>
                    <?php if ($isFinalizedPartyCreator): ?>
                        <a href="student_profile.php" class="grid_text grid_a">
                            View My Party <img src="../includes/img/right_arrow_blue.png" alt="">
                        </a>
                    <?php else: ?>
                        <a href="student_register_party.php" class="grid_text grid_a">
                            Register Now <img src="../includes/img/right_arrow_blue.png" alt="">
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Recent Activity -->
    <div class="recent-activity-container mt-8">
        <h2 class="section-title text-2xl font-semibold text-gray-800 mb-6">Recent Activity</h2>
        <div class="activity-card bg-white rounded-lg shadow p-6">
            <div class="activity-list space-y-4">
                <?php
                // Generate the voter_hash based on user_id session variable
                $voter_hash = md5($_SESSION['user_id']);  // Ensure this matches the way it's stored in the db

                try {
                    $database = new Database();
                    $conn = $database->connect();

                    // Update the query to use voter_hash instead of user_id
                    $stmt = mysqli_prepare($conn, "
                        SELECT v.timestamp, e.title, p.position_name AS position, p.rank AS position_rank, CONCAT(u.first_name, ' ', u.last_name) AS candidate_name
                        FROM votes v
                        JOIN elections e ON v.election_id = e.id
                        JOIN positions p ON v.position_id = p.id
                        JOIN candidates c ON v.candidate_id = c.id
                        JOIN users u ON c.student_id = u.student_id
                        WHERE v.user_id = ?
                        ORDER BY p.rank ASC, v.timestamp DESC
                        LIMIT 5
                    ");

                    mysqli_stmt_bind_param($stmt, "s", $user_id);  // Use voter_hash for binding
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    if (mysqli_num_rows($result) > 0) {
                        while ($vote = mysqli_fetch_assoc($result)) {
                            echo '<div class="activity-item flex items-center space-x-4">';
                            echo '<div class="activity-icon flex-shrink-0">';
                            echo '<img class="check_img"src="../includes/img/checkmark_green.png" alt="">';
                            echo '</div>';
                            echo '<div class="activity-details">';
                            echo '<p class="activity-description text-sm text-gray-600">';
                            echo 'Voted for <span class="font-medium">' . htmlspecialchars($vote['candidate_name']) . '</span> ';
                            echo 'as <span class="font-medium">' . htmlspecialchars($vote['position']) . '</span> ';
                            echo 'in <span class="font-medium">' . htmlspecialchars($vote['title']) . '</span>';
                            echo '</p>';
                            echo '<p class="activity-timestamp text-xs text-gray-500">' . date('M j, Y g:i A', strtotime($vote['timestamp'])) . '</p>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p class="no-activity-message text-gray-600 text-center">No recent activity to display.</p>';
                    }
                } catch (Exception $e) {
                    echo '<p class="error-message text-red-600 text-center">Error loading recent activity: ' . $e->getMessage() . '</p>';
                }
                ?>
            </div>
        </div>
    </div>

</body>

</html>