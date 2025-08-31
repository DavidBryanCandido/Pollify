<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/admin_login.php');
    exit();
}

require_once '../includes/db_connection.php';
$db = new Database();

try {
    $conn = $db->connect();
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Fetch finalized parties and their members
$query = "
SELECT 
    p.id AS party_id,
    p.party_name,
    p.vision,
    p.mission,
    p.status,
    p.election_id,
    e.title AS election_title,
    u.id AS user_id,
    u.student_id,
    u.first_name,
    u.last_name,
    c.position_id,
    pos.position_name, 
    COALESCE(c.photo_url, u.photo_url) as photo_url
FROM 
    partylist p
INNER JOIN 
    elections e ON p.election_id = e.id
INNER JOIN 
    candidates c ON p.id = c.partylist_id
INNER JOIN 
    users u ON c.user_id = u.id
INNER JOIN 
    positions pos ON c.position_id = pos.id
WHERE 
    p.is_finalized = TRUE
ORDER BY 
    p.party_name, pos.rank;
";

$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

// Organize data by party
$parties = [];
while ($row = $result->fetch_assoc()) {
    // echo ("Party ID: {$row['party_id']}, Election ID: {$row['election_id']}, Election Title: {$row['election_title']}");
    $party_id = $row['party_id'];

    if (!isset($parties[$party_id])) {
        $parties[$party_id] = [
            'party_name' => $row['party_name'],
            'election_title' => $row['election_title'],
            'election_id' => $row['election_id'],
            'members' => [],
            'vision' => $row['vision'],
            'mission' => $row['mission'],
            'status' => $row['status'], // Include status
        ];
        $parties[$party_id]['vision'] = $row['vision'];
        $parties[$party_id]['mission'] = $row['mission'];
    }
    $parties[$party_id]['members'][] = [
        'user_id' => $row['user_id'],
        'election_id' => $row['election_id'],
        'student_id' => $row['student_id'],
        'first_name' => $row['first_name'],
        'last_name' => $row['last_name'],
        'position_id' => $row['position_id'],
        'position_name' => $row['position_name'],
        'photo_url' => getPhotoUrl($row['photo_url'])
    ];
}
$stmt->close();

// Function to get the correct photo URL
function getPhotoUrl($photo_url) {
    if (empty($photo_url)) {
        return '../includes/img/default_user_profile.png';
    }
    
    // Check if the photo exists in students/uploads
    if (file_exists('../students/' . $photo_url)) {
        return '../students/' . $photo_url;
    }
    
    // Check if the photo exists in includes/profile_photos
    if (file_exists('../includes/profile_photos/' . $photo_url)) {
        return '../includes/profile_photos/' . $photo_url;
    }
    
    // If photo not found in either location, return default
    return '../includes/img/default_user_profile.png';
}

// Approve Party and Save Members in Candidates Table
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_party_id'])) {
    $party_id = $_POST['approve_party_id'];
    $members = json_decode($_POST['party_members'], true);

    try {
        $conn = $db->connect();
        $stmt = $conn->prepare("UPDATE partylist SET status = 'approved' WHERE id = ?");
        $stmt->bind_param("s", $party_id);
        $stmt->execute();

        foreach ($members as $member) {
            $stmt = $conn->prepare("
                INSERT INTO candidates 
                (id, election_id, user_id, student_id, position_id, partylist_id, status, created_at) 
                VALUES (UUID(), ?, ?, ?, ?, ?, 'approved', NOW())
            ");
            $stmt->bind_param(
                "sssss",
                $_POST['election_id'],
                $member['user_id'],
                $member['student_id'],
                $member['position_id'],
                $party_id
            );
            $stmt->execute();
        }

        header("Location: admin_manage_party.php?success=1");
        exit();
    } catch (Exception $e) {
        die("Error approving party: " . $e->getMessage());
    }
}



$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pollify | Approve Party Lists</title>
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

    <div class="approve_party_con">
        <h1 class="approve_party_h1">Approve Party List</h1>
        <p class="a_p_e">Approve finalized partylists for the election.</p>
        <div class="grid_approve_card">
            <?php foreach ($parties as $party_id => $party): ?>
                <!-- <p>Debug - Party ID: <?php echo htmlspecialchars($party_id); ?></p> -->
                <!-- <p>Debug - Election ID: <?php echo htmlspecialchars($party['election_id'] ?? 'No election_id'); ?></p> -->
                <!-- <p>Debug - Election Title: <?php echo htmlspecialchars($party['election_title'] ?? 'No election_title'); ?></p> -->

                <form method="POST" action="admin_manage_party.php">
                    <input type="hidden" name="approve_party_id" value="<?php echo htmlspecialchars($party_id); ?>">
                    <input type="hidden" name="election_id" value="<?php echo htmlspecialchars($party['election_id'] ?? ''); ?>">
                    <input type="hidden" name="election_title" value="<?php echo htmlspecialchars($party['election_title'] ?? ''); ?>">
                    <input type="hidden" name="party_members" value='<?php echo json_encode($party['members']); ?>'>
                    <div class="approve_card">
                        <div class="party_n_e">
                            <h2 class="party_election_title"><?php echo htmlspecialchars($party['election_title']); ?></h2>
                            <h2 class="party_name_text"><?php echo htmlspecialchars($party['party_name']); ?></h2>
                        </div>
                        <div class="approve_card_member">
                            <div class="approve_card_member_con">
                                <?php foreach ($party['members'] as $member): ?>
                                    <div class="approve_card_inner">
                                        <div class="party_photo_con">
                                            <img src="<?php echo htmlspecialchars($member['photo_url']); ?>" alt="" class="party_photo">
                                        </div>
                                        <p class="name_position_ name_"><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></p>
                                        <p class="name_position_"><?php echo htmlspecialchars($member['position_name']); ?></p>
                                        
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="side_btn_con">
                                <input type="hidden" name="vision" value="<?php echo htmlspecialchars($party['vision'] ?? ''); ?>">
                                <input type="hidden" name="mission" value="<?php echo htmlspecialchars($party['mission'] ?? ''); ?>">
                                <button type="button" class="vision_party_btn">View Vision</button>
                                <button type="button" class="mission_party_btn">View Mission</button>
                                <button
                                    class="approve_party_btn"
                                    type="submit"
                                    <?php echo ($party['status'] === 'approved') ? 'disabled title="This party is already approved."' : ''; ?>>
                                    Approve
                                </button>

                            </div>

                        </div>
                    </div>
                </form>
            <?php endforeach; ?>
        </div>
    </div>
    <!-- Vision Modal -->
    <div id="visionModal" class="v_m_modal" style="display: none;">
        <div class="v_m_modal_content">
            <span class="close__btn">&times;</span>
            <h2 class="party_v_m_h2">Party Vision</h2>
            <p id="visionContent" class="missionContent_p"></p>
        </div>
    </div>

    <!-- Mission Modal -->
    <div id="missionModal" class="v_m_modal" style="display: none;">
        <div class="v_m_modal_content">
            <span class="close__btn">&times;</span>
            <h2 class="party_v_m_h2">Party Mission</h2>
            <p id="missionContent" class="missionContent_p"></p>
        </div>
    </div>

</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const visionModal = document.getElementById('visionModal');
        const missionModal = document.getElementById('missionModal');
        const visionContent = document.getElementById('visionContent');
        const missionContent = document.getElementById('missionContent');

        document.querySelectorAll('.vision_party_btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const partyVision = this.closest('.side_btn_con').querySelector('input[name="vision"]').value;
                visionContent.textContent = partyVision || 'No vision provided.';
                visionModal.style.display = 'flex';
            });
        });

        document.querySelectorAll('.mission_party_btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const partyMission = this.closest('.side_btn_con').querySelector('input[name="mission"]').value;
                missionContent.textContent = partyMission || 'No mission provided.';
                missionModal.style.display = 'flex';
            });
        });

        document.querySelectorAll('.close__btn').forEach(btn => {
            btn.addEventListener('click', function() {
                visionModal.style.display = 'none';
                missionModal.style.display = 'none';
            });
        });

        window.addEventListener('click', function(e) {
            if (e.target === visionModal) visionModal.style.display = 'none';
            if (e.target === missionModal) missionModal.style.display = 'none';
        });
    });
</script>

</html>