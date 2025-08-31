<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/admin_login.php');
    exit();
}

require_once '../includes/db_connection.php';
if (!$conn) {
    die("Database connection not initialized.");
}

// Get election ID from GET request
$election_id = isset($_GET['id']) ? $_GET['id'] : '';

$election = null;
if ($election_id > 0) {
    $stmt = $conn->prepare("SELECT title, start_date, end_date, status FROM elections WHERE id = ?");
    $stmt->bind_param("i", $election_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $election = $result->fetch_assoc();
    $stmt->close();
}

// Fetch positions
$query_positions = "SELECT id, position_name FROM positions ORDER BY id ASC";
$result_positions = mysqli_query($conn, $query_positions);

if (!$result_positions) {
    die("Error fetching positions: " . mysqli_error($conn));
}

$positions = [];
while ($row = mysqli_fetch_assoc($result_positions)) {
    $positions[] = $row;
}

// Fetch candidates and votes
$query_candidates = "
    SELECT 
        CONCAT(users.first_name, ' ', users.last_name) AS candidate_name,
        partylist.party_name AS party_name,
        candidates.position_id,
        COUNT(votes.candidate_id) AS total_votes,
        users.photo_url AS photo_url,
        (SELECT COUNT(DISTINCT voter_hash) 
         FROM votes 
         WHERE votes.election_id = ?) AS total_voters
    FROM candidates
    LEFT JOIN users ON candidates.user_id = users.id
    LEFT JOIN partylist ON candidates.partylist_id = partylist.id
    LEFT JOIN votes ON candidates.id = votes.candidate_id AND votes.election_id = ?
    WHERE candidates.election_id = ?
    GROUP BY candidates.id
    ORDER BY candidates.position_id ASC, total_votes DESC";

$stmt_candidates = $conn->prepare($query_candidates);
if (!$stmt_candidates) {
    die("Error preparing query: " . $conn->error);
}

$stmt_candidates->bind_param("sss", $election_id, $election_id, $election_id);
$stmt_candidates->execute();
$result_candidates = $stmt_candidates->get_result();

if (!$result_candidates) {
    die("Error fetching candidates: " . $stmt_candidates->error);
}

$candidates_by_position = [];
while ($row = $result_candidates->fetch_assoc()) {
    $candidates_by_position[$row['position_id']][] = $row;
}
$stmt_candidates->close();

// Calculate total votes for each position (for use in the modal)
$total_votes_by_position = [];
foreach ($positions as $position) {
    $total = 0;
    if (isset($candidates_by_position[$position['id']])) {
        foreach ($candidates_by_position[$position['id']] as $candidate) {
            $total += (int)$candidate['total_votes'];
        }
    }
    $total_votes_by_position[$position['id']] = $total;
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pollify | Manage Election Result</title>
    <link rel="stylesheet" href="../includes/css/admin_styles.css">

</head>

<body>
    <!-- Navigation -->
    <nav class="admin_nav">
        <div class="container">
            <div class="left_nav_con">
                <a href="admin_dashboard.php" class="back_text"><img src="../includes/img/left_arrow_white.png" alt="">Back</a>
                <h1 class="dashboard-title">Pollify</h1>
            </div>
            <div style="display: flex; align-items: center;">
                <span class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="../admin/auth/admin_logout.php" class="logout-link">
                    <img src="../includes/img/logout.png" alt="->"> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="admin_manage_result_container">
        <?php if ($election): ?>
            <div class="admin_manage_result_top">
                <div class="election_title_h1_con">
                    <h1 class="election_title_h1"><?php echo htmlspecialchars($election['title']); ?></h1>
                </div>
                <div class="election_grid_stuff">
                    <div>
                        <p class="start_date_p tag_P">Start: <?php echo date('Y-m-d h:i A', strtotime($election['start_date'])); ?></p>
                        <p class="end_date_p tag_P">End: <?php echo date('Y-m-d h:i A', strtotime($election['end_date'])); ?></p>
                    </div>
                    <div>
                        <p class="show_election_status tag_P">Status: <?php echo htmlspecialchars($election['status']); ?></p>
                        <button class="view-final-result-btn tag_P">Winner</button>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="admin_manage_result_top">
                <p class="error-message">Election not found.</p>
            </div>
        <?php endif; ?>


        <div class="admin_manage_result_bottom">
            <?php foreach ($positions as $position): ?>
                <div class="position_container">
                    <h1 class="position_h1"><?php echo htmlspecialchars($position['position_name']); ?></h1>
                    <div class="candidates_container">
                        <?php if (!empty($candidates_by_position[$position['id']])): ?>
                            <?php
                            // Calculate the total votes for all candidates in this position
                            $total_votes_for_position = array_sum(array_column($candidates_by_position[$position['id']], 'total_votes'));
                            ?>
                            <?php foreach ($candidates_by_position[$position['id']] as $candidate):
                                $vote_percentage = $total_votes_for_position > 0
                                    ? round(($candidate['total_votes'] / $total_votes_for_position) * 100, 2)
                                    : 0;
                            ?>
                                <div class="candidate_container">
                                    <div class="can_par_container">
                                        <p class="candidate_name can_par"><?php echo htmlspecialchars($candidate['candidate_name']); ?></p>
                                        <p class="party_name can_par"><?php echo htmlspecialchars($candidate['party_name']); ?></p>
                                        <p class="party_vote_total can_par">Votes: <?php echo $candidate['total_votes']; ?></p>
                                    </div>
                                    <div class="moving_bar_container">
                                        <div class="moving_bar" style="width: <?php echo $vote_percentage; ?>%;"></div>
                                        <p class="vote_percentage"><?php echo $vote_percentage; ?>%</p>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="no_candidates">No candidates available for this position.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
    <div id="winnerModal" class="result_modal">
        <div class="modal_content">
            <span class="close_btn">&times;</span>
            <div class="modal_header">
                <div class="modal_img_con">
                    <img src="../includes/img/modal_img.png" alt="" class="modal_img">
                </div>
                <h2 class="modal_election_title"><?= htmlspecialchars($election['title'] ?? 'Election Title') ?></h2>
            </div>
            <div class="winner_details_pyramid">
                <!-- Top: Highest Votes (President or highest-voted position) -->
                <?php
                foreach ($positions as $index => $position) {
                    if (isset($candidates_by_position[$position['id']]) && !empty($candidates_by_position[$position['id']])) {
                        $winner = $candidates_by_position[$position['id']][0];
                        if ($index === 0) { // First position in the pyramid (e.g., President)
                ?>
                            <div class="winner_top">
                                <div class="winner_info win_top">
                                    <div class="winner_img_con">
                                        <img
                                            src="<?= !empty($winner['photo_url']) ? htmlspecialchars($winner['photo_url']) : '../includes/img/default_user_profile2.png' ?>"
                                            alt="<?= htmlspecialchars($winner['candidate_name'] ?? 'N/A') ?>'s Photo"
                                            class="winner_img" />
                                    </div>

                                    <div class="winner_name_party_con">
                                        <p class="winner_position_p winner_text"><?= htmlspecialchars($position['position_name']) ?></p>
                                        <h3 class="winner_name winner_text">
                                            <?= $winner['total_votes'] == 0 ? 'N/A' : htmlspecialchars($winner['candidate_name']) ?>
                                        </h3>
                                        <p class="winner_party winner_text">
                                            <?= $winner['total_votes'] == 0 ? 'N/A' : htmlspecialchars($winner['party_name']) ?>
                                        </p>
                                        <?php
                                        $votes = (int)$winner['total_votes'];
                                        $total = $total_votes_by_position[$position['id']] ?? 0;
                                        $percent = $total > 0 ? round(($votes / $total) * 100, 2) : 0;
                                        ?>
                                        <p class="vote_count winner_text">
                                            <?= htmlspecialchars($votes) ?> Votes (<?= $percent ?>%)
                                        </p>
                                    </div>
                                </div>
                            </div>
                <?php
                        }
                    }
                }
                ?>

                <!-- Bottom: Next two winners -->
                <div class="winner_bottom">
                    <?php
                    foreach ($positions as $index => $position) {
                        if ($index > 0 && $index <= 99 && isset($candidates_by_position[$position['id']]) && !empty($candidates_by_position[$position['id']])) {
                            $winner = $candidates_by_position[$position['id']][0];
                    ?>
                            <div class="winner_info win_bottom">
                                <div class="winner_img_con">
                                    <img
                                        src="<?= !empty($winner['photo_url']) ? htmlspecialchars($winner['photo_url']) : '../includes/img/default_user_profile2.png' ?>"
                                        alt="<?= htmlspecialchars($winner['candidate_name'] ?? 'N/A') ?>'s Photo"
                                        class="winner_img" />
                                </div>
                                <div class="winner_name_party_con">
                                    <p class="winner_position_p winner_text"><?= htmlspecialchars($position['position_name']) ?></p>
                                    <h3 class="winner_name winner_text">
                                        <?= $winner['total_votes'] == 0 ? 'N/A' : htmlspecialchars($winner['candidate_name']) ?>
                                    </h3>
                                    <p class="winner_party winner_text">
                                        <?= $winner['total_votes'] == 0 ? 'N/A' : htmlspecialchars($winner['party_name']) ?>
                                    </p>
                                    <?php
                                    $votes = (int)$winner['total_votes'];
                                    $total = $total_votes_by_position[$position['id']] ?? 0;
                                    $percent = $total > 0 ? round(($votes / $total) * 100, 2) : 0;
                                    ?>
                                    <p class="vote_count winner_text">
                                        <?= htmlspecialchars($votes) ?> Votes (<?= $percent ?>%)
                                    </p>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>

                <!-- Bottom: Next two winners -->
                <div class="winner_bottom">
                    <?php
                    foreach ($positions as $index => $position) {
                        if ($index > 0 && $index <= 99 && isset($candidates_by_position[$position['id']]) && !empty($candidates_by_position[$position['id']])) {
                            // Fetch the candidate with the highest votes for this position
                            $winner = $candidates_by_position[$position['id']][0];
                    ?>
                            <div class="winner_info win_bottom">
                                <div class="winner_img_con">
                                    <img
                                        src="<?= !empty($winner['photo_url']) ? htmlspecialchars($winner['photo_url']) : '../includes/img/default_user_profile2.png' ?>"
                                        alt="<?= htmlspecialchars($winner['photo_url']) ?>'s Photo"
                                        class="winner_img" />
                                </div>
                                <div class="winner_name_party_con">
                                    <p class="winner_position_p winner_text"><?= htmlspecialchars($position['position_name']) ?></p>
                                    <h3 class="winner_name winner_text"><?= htmlspecialchars($winner['candidate_name']) ?></h3>
                                    <p class="winner_party winner_text"><?= htmlspecialchars($winner['party_name']) ?></p>
                                    <?php
                                    $votes = (int)$winner['total_votes'];
                                    $total = $total_votes_by_position[$position['id']] ?? 0;
                                    $percent = $total > 0 ? round(($votes / $total) * 100, 2) : 0;
                                    ?>
                                    <p class="vote_count winner_text">
                                        <?= htmlspecialchars($votes) ?> Votes (<?= $percent ?>%)
                                    </p>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>



</body>
<script>
    document.querySelector('.view-final-result-btn').addEventListener('click', function() {
        document.getElementById('winnerModal').style.display = 'block';
    });

    document.querySelector('.close_btn').addEventListener('click', function() {
        document.getElementById('winnerModal').style.display = 'none';
    });

    window.addEventListener('click', function(event) {
        const modal = document.getElementById('winnerModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
</script>

</html>