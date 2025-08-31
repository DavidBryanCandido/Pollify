<?php
session_start();

// Check if user is logged in and is a student
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'student') {
    header('Location: ../students/auth/student_login.php');
    exit();
}

require_once '../includes/db_connection.php';
if (!$conn) {
    die("Database connection not initialized.");
}

// Fetch all elections from the database
$query = "SELECT id, title, start_date, end_date, description, status FROM elections ORDER BY start_date DESC";
$result = mysqli_query($conn, $query);

// Check for errors
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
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
                <a href="student_dashboard.php" class="back_text">
                    <img src="../includes/img/left_arrow_white.png" alt="">
                    Back
                </a>
                <h1 class="dashboard-title">All Active Election</h1>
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
        <!-- Grid -->
        <div class="out_grid">
            <h1 class="grip_title_h1">All Elections</h1>

            <!-- Display the error message if it exists -->
            <?php if (isset($_SESSION['error_message'])): ?>
                <div id="error-message" style="margin-bottom: 1rem; color: red; font-size: 14px; font-style: italic;">
                    <?php echo $_SESSION['error_message']; ?>
                </div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

            <div class="grid_container">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($election = mysqli_fetch_assoc($result)): ?>
                        <?php
                        // Status badge color
                        $status = strtolower($election['status']);
                        $badgeClass = 'badge';
                        switch ($status) {
                            case 'ongoing': $badgeClass .= ' badge-ongoing'; break;
                            case 'scheduled': $badgeClass .= ' badge-scheduled'; break;
                            case 'completed': $badgeClass .= ' badge-completed'; break;
                            case 'cancelled': $badgeClass .= ' badge-cancelled'; break;
                            default: $badgeClass .= ' badge-default'; break;
                        }
                        // Truncate description
                        $desc = htmlspecialchars($election['description']);
                        $descShort = strlen($desc) > 120 ? substr($desc, 0, 120) . '...' : $desc;
                        ?>
                        <div class="grid_card election_card">
                            <div class="grid_card_in">
                                <div class="election-header">
                                    <h2 class="grid_title_h2 grid_texts"><?php echo htmlspecialchars($election['title']); ?></h2>
                                    <span class="<?php echo $badgeClass; ?>"><?php echo ucfirst($status === 'scheduled' ? 'Upcoming' : $status); ?></span>
                                </div>
                                <div class="election-dates grid_texts">
                                    <span class="date_text"><span class="date-icon">📅</span> <?php echo date("F d, Y | h:i A", strtotime($election['start_date'])); ?></span>
                                    
                                    <span class="date_text"><span class="date-icon">📅</span> <?php echo date("F d, Y | h:i A", strtotime($election['end_date'])); ?></span>
                                </div>
                                <p class="grid_text grid_texts election-description"><?php echo $descShort; ?><?php if (strlen($desc) > 120): ?> <span title="<?php echo $desc; ?>">Read more</span><?php endif; ?></p>
                                <?php
                                // Check if the election is completed or the user has already voted
                                $sql_check_vote_and_status = "
    SELECT e.status, v.id AS vote_id
    FROM elections e
    LEFT JOIN votes v ON v.election_id = e.id AND v.user_id = ?
    WHERE e.id = ?
";
                                $stmt_check_vote_and_status = $conn->prepare($sql_check_vote_and_status);
                                $stmt_check_vote_and_status->bind_param("ss", $_SESSION['user_id'], $election['id']);
                                $stmt_check_vote_and_status->execute();
                                $result_check_vote_and_status = $stmt_check_vote_and_status->get_result();
                                $vote_status = $result_check_vote_and_status->fetch_assoc();

                                $has_voted = !empty($vote_status['vote_id']);
                                $is_completed = $vote_status['status'] === 'completed';

                                // Display the "Vote Now" link or a disabled button based on the result
                                echo '<div class="election-actions">';
                                if ($is_completed) {
                                    echo '<a class="grid_tag_a disabled" href="../students/student_election_details.php?id=' . htmlspecialchars($election['id']) . '" style="pointer-events:auto;opacity:1;">Election Ended</a>';
                                } elseif ($has_voted) {
                                    echo '<a class="grid_tag_a disabled" href="../students/student_election_details.php?id=' . htmlspecialchars($election['id']) . '" style="pointer-events:auto;opacity:1;">You Voted</a>';
                                } else {
                                    echo '<a class="grid_tag_a" href="../students/student_election_details.php?id=' . htmlspecialchars($election['id']) . '">
                                        Vote Now<img src="../includes/img/right_arrow_white.png" alt="">
                                    </a>';
                                }
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no_election">
                        <p class="no_election_p">There are no elections yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</body>
<script>
    // Use JavaScript to make the error message disappear after a few seconds
    setTimeout(function() {
        const errorMessage = document.getElementById('error-message');
        if (errorMessage) {
            errorMessage.style.display = 'none';
        }
    }, 5000); // 5000 milliseconds = 5 seconds
</script>

<style>
.election-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}
.badge {
    padding: 0.3em 0.8em;
    border-radius: 12px;
    font-size: 0.9em;
    font-weight: bold;
    color: #fff;
    margin-left: 0.5em;
    text-transform: capitalize;
}
.badge-ongoing { background: #22c55e; }
.badge-scheduled { background: #fbbf24; color: #222; }
.badge-completed { background: #6b7280; }
.badge-cancelled { background: #ef4444; }
.badge-default { background: #a0aec0; }
.election-dates .date-icon { margin-right: 0.3em; }
.election_card { border: 2px solid #e5e7eb; transition: box-shadow 0.2s; }
.election_card:hover { box-shadow: 0 4px 16px rgba(34,197,94,0.12); border-color: #22c55e; }
.election-description { font-size: 0.98em; color: #444; }
.election-actions { margin-top: 1em; display: flex; gap: 1em; align-items: center; }
.view_details_link { color: #2563eb; text-decoration: underline; font-size: 0.95em; }
.view_details_link:hover { color: #1d4ed8; }
</style>

</html>